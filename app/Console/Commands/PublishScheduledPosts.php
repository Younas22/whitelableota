<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';

    protected $description = 'Publish scheduled blog posts whose scheduled time has arrived';

    public function handle(): int
    {
        // The admin form saves "Scheduled Date/Time" exactly as typed (local time),
        // so compare against the clock in that same timezone.
        $tz  = config('app.blog_schedule_timezone') ?: config('app.timezone');
        $now = now($tz)->format('Y-m-d H:i:s');

        $posts = BlogPost::scheduled()
            ->where('scheduled_at', '<=', $now)
            ->with('category')
            ->get();

        if ($posts->isEmpty()) {
            $this->line('No scheduled posts due.');
            return self::SUCCESS;
        }

        foreach ($posts as $post) {
            $post->forceFill([
                'status'       => 'published',
                'published_at' => now(),
                'scheduled_at' => null,
            ])->save();

            $post->category?->updatePostsCount();

            $this->info("Published #{$post->id}: {$post->title}");
        }

        return self::SUCCESS;
    }
}
