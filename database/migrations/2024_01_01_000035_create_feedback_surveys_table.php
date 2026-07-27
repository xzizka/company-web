<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('questions');
            $table->string('type')->default('nps');
            $table->string('target_model')->nullable();
            $table->integer('target_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('responses_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['target_model', 'target_id']);
        });

        Schema::create('feedback_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feedback_survey_id')->constrained()->cascadeOnDelete();
            $table->string('session_id');
            $table->string('visitor_name')->nullable();
            $table->string('visitor_email')->nullable();
            $table->json('answers');
            $table->integer('score')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index('score');
            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_responses');
        Schema::dropIfExists('feedback_surveys');
    }
};
