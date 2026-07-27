<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversion_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->string('event_category')->default('general');
            $table->string('target_model')->nullable();
            $table->integer('target_id')->nullable();
            $table->decimal('value', 10, 2)->nullable();
            $table->string('currency', 3)->default('EUR');
            $table->string('session_id');
            $table->string('visitor_id')->nullable();
            $table->string('referrer')->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index('event_name');
            $table->index('event_category');
            $table->index(['target_model', 'target_id']);
            $table->index('created_at');
            $table->index('utm_source');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversion_events');
    }
};
