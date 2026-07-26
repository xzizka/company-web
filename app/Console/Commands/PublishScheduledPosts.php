<?php

namespace App\Console\Commands;

use App\Models\BlogArticle;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';
    protected $description = 'Publish blog articles that are scheduled and past their publish date';

    public function handle()
    {
        $posts = BlogArticle::where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($posts as $post) {
            $post->update([
                'status' => 'published',
                'published_at' => $post->scheduled_at,
            ]);
            $count++;
            $this->info("Published: {$post->title}");
        }

        $this->info("Published {$count} scheduled post(s).");
        return Command::SUCCESS;
    }
}
