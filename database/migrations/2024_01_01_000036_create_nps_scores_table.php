<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nps_scores', function (Blueprint $table) {
            $table->id();
            $table->integer('score');
            $table->string('category')->nullable();
            $table->text('feedback')->nullable();
            $table->string('visitor_name')->nullable();
            $table->string('visitor_email')->nullable();
            $table->string('session_id');
            $table->string('source')->default('website');
            $table->timestamps();

            $table->index('score');
            $table->index('category');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nps_scores');
    }
};
