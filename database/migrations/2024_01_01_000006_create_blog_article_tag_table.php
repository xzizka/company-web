<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_article_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->unique(['blog_article_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_article_tag');
    }
};
