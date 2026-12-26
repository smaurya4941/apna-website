<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';

    protected $description = 'Mark scheduled blog posts as published once their time has come';

    public function handle(): int
    {
        // Visitors already see these posts (BlogPost::published); this updates the status for the team.
        BlogPost::where('status', 'Scheduled')->where('published_at', '<=', now())->get()
            ->each(function (BlogPost $post) {
                $post->update(['status' => 'Published']);
                $this->info("Published: {$post->title}");
            });

        return self::SUCCESS;
    }
}
