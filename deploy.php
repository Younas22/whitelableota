<?php
/**
 * WhiteLabelOTA — live deploy endpoint.
 *
 * Pulls the latest code from GitHub (origin/main) into this folder and refreshes Laravel.
 *
 *   Manual:          https://www.whitelabelota.com/deploy.php?token=YOUR_DEPLOY_TOKEN
 *   GitHub webhook:  same URL without the token, Content type = application/json,
 *                    Secret = YOUR_DEPLOY_TOKEN (verified via X-Hub-Signature-256).
 *
 * The token lives in .env as DEPLOY_TOKEN=... (never commit it).
 * Log: storage/logs/deploy.log
 */

declare(strict_types=1);

@set_time_limit(300);
ignore_user_abort(true);
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$root   = __DIR__;
$branch = 'main';

function env_value(string $file, string $key): string
{
    if (!is_readable($file)) {
        return '';
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        if (trim($k) === $key) {
            return trim(trim($v), "\"'");
        }
    }
    return '';
}

$token = env_value($root . '/.env', 'DEPLOY_TOKEN');
if (strlen($token) < 20) {
    http_response_code(503);
    exit("Deploy disabled: set DEPLOY_TOKEN (20+ chars) in .env\n");
}

// --- Authorization: ?token=... (manual) or GitHub HMAC signature (webhook) ---
$payload    = (string) file_get_contents('php://input');
$given      = (string) ($_GET['token'] ?? ($_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? ''));
$signature  = (string) ($_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '');
$authorized = ($given !== '' && hash_equals($token, $given))
    || ($signature !== '' && hash_equals('sha256=' . hash_hmac('sha256', $payload, $token), $signature));

if (!$authorized) {
    http_response_code(403);
    exit("Forbidden\n");
}

// --- GitHub events ---
$event = (string) ($_SERVER['HTTP_X_GITHUB_EVENT'] ?? 'manual');
if ($event === 'ping') {
    exit("pong - webhook connected\n");
}
if ($event === 'push') {
    $data = json_decode($payload, true);
    if (!is_array($data) && isset($_POST['payload'])) {
        $data = json_decode((string) $_POST['payload'], true);
    }
    if (($data['ref'] ?? '') !== 'refs/heads/' . $branch) {
        exit('Skipped: push was not to ' . $branch . "\n");
    }
} elseif ($event !== 'manual') {
    exit("Skipped event: {$event}\n");
}

// --- One deploy at a time ---
@mkdir($root . '/storage/framework', 0755, true);
$lock = fopen($root . '/storage/framework/deploy.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    http_response_code(409);
    exit("Another deploy is already running. Try again in a minute.\n");
}

$home     = dirname($root);
$php      = is_executable('/usr/local/bin/php') ? '/usr/local/bin/php' : 'php';
$composer = is_file($home . '/bin/composer') ? $home . '/bin/composer' : 'composer';
$envVars  = [
    'HOME'          => $home,
    'COMPOSER_HOME' => $home . '/.composer',
    'PATH'          => '/usr/local/bin:/usr/bin:/bin:/usr/local/cpanel/3rdparty/lib/path-bin',
];

$log = [];
$failed = false;

function run(string $cmd, string $cwd, array $env, array &$log, bool &$failed): string
{
    if ($failed) {
        return '';
    }
    $proc = proc_open($cmd . ' 2>&1', [1 => ['pipe', 'w']], $pipes, $cwd, $env);
    if (!is_resource($proc)) {
        $failed = true;
        $log[] = "$ {$cmd}\n!! could not start process (proc_open disabled?)";
        return '';
    }
    $out  = (string) stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $code = proc_close($proc);
    $log[] = "$ {$cmd}\n" . rtrim($out) . ($code !== 0 ? "\n!! exit code {$code}" : '');
    if ($code !== 0) {
        $failed = true;
    }
    return trim($out);
}

if (!function_exists('proc_open')) {
    http_response_code(500);
    exit("proc_open is disabled on this server.\n");
}

$started = date('Y-m-d H:i:s');
$old = run('git rev-parse HEAD', $root, $envVars, $log, $failed);
run('git fetch --prune origin ' . $branch, $root, $envVars, $log, $failed);
run('git reset --hard origin/' . $branch, $root, $envVars, $log, $failed);
$new = run('git rev-parse HEAD', $root, $envVars, $log, $failed);

if (!$failed && $old !== $new) {
    $changed = run("git diff --name-only {$old} {$new}", $root, $envVars, $log, $failed);
    if (preg_match('/^composer\.(json|lock)$/m', $changed)) {
        run("{$php} {$composer} install --no-dev --no-interaction --prefer-dist --optimize-autoloader", $root, $envVars, $log, $failed);
    }
    if (preg_match('#^database/migrations/#m', $changed)) {
        run("{$php} artisan migrate --force", $root, $envVars, $log, $failed);
    }
}
run("{$php} artisan optimize:clear", $root, $envVars, $log, $failed);

$summary = sprintf(
    "[%s] %s deploy (%s): %s -> %s\n",
    $started,
    $failed ? 'FAILED' : 'OK',
    $event,
    substr($old, 0, 7) ?: '?',
    substr($new, 0, 7) ?: '?'
);
$body = $summary . "\n" . implode("\n\n", $log) . "\n";

@file_put_contents($root . '/storage/logs/deploy.log', $body . str_repeat('-', 60) . "\n", FILE_APPEND);
flock($lock, LOCK_UN);

http_response_code($failed ? 500 : 200);
echo $body;
