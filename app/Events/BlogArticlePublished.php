<?php

namespace App\Events;

use App\Models\BlogArticle;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BlogArticlePublished
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public BlogArticle $article,
        public string $action,
    ) {}
}
