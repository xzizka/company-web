<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ab_tests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('variants');
            $table->string('status')->default('draft')->index();
            $table->integer('traffic_percentage')->default(100);
            $table->integer('winner_variant_id')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ab_test_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ab_test_id')->constrained()->cascadeOnDelete();
            $table->string('session_id');
            $table->integer('variant_id');
            $table->timestamps();

            $table->unique(['ab_test_id', 'session_id']);
            $table->index('variant_id');
        });

        Schema::create('ab_test_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ab_test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ab_test_assignment_id')->constrained()->cascadeOnDelete();
            $table->string('event_name');
            $table->decimal('value', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['ab_test_id', 'event_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ab_test_conversions');
        Schema::dropIfExists('ab_test_assignments');
        Schema::dropIfExists('ab_tests');
    }
};
