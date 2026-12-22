<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('episode_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained()->cascadeOnDelete();
            $table->foreignId('language_id')->constrained()->restrictOnDelete();
            $table->string('video_url', 2048);
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamps();

            $table->unique(['episode_id', 'language_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('episode_videos');
    }
};
