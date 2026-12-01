<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $replySubject }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; line-height: 1.6; color: #1e293b; background-color: #f1f5f9; }
    .wrap { max-width: 600px; margin: 24px auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
    .header { background: #2563eb; color: #ffffff; padding: 22px 30px; }
    .header h1 { font-size: 17px; font-weight: 800; }
    .body { padding: 28px 30px; }
    .body p { font-size: 14px; color: #334155; margin-bottom: 14px; }
    .quote { margin-top: 24px; padding: 14px 16px; border-left: 3px solid #bfdbfe; background: #eff6ff; font-size: 13px; color: #475569; }
    .quote strong { color: #0f172a; }
    .footer { text-align: center; padding: 18px; font-size: 12px; color: #94a3b8; }
</style>
</head>
<body>
    <div class="wrap">
        <div class="header"><h1>{{ config('app.name') }}</h1></div>
        <div class="body">
            {{-- Escaped, line breaks kept --}}
            <p>{!! nl2br(e($replyBody)) !!}</p>

            <div class="quote">
                <strong>Your message on {{ $contact->created_at->format('M j, Y') }}:</strong><br>
                @if($contact->subject)<em>{{ $contact->subject }}</em><br>@endif
                {!! nl2br(e(\Illuminate\Support\Str::limit($contact->message, 1200))) !!}
            </div>
        </div>
        <div class="footer">&copy; {{ date('Y') }} {{ config('app.name') }} · You can reply directly to this email.</div>
    </div>
</body>
</html>
