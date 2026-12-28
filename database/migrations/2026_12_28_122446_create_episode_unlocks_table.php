<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('episode_unlocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained()->restrictOnDelete();
            $table->foreignId('viewer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('episode_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('points_spent');
            // created_at açılış zamanıdır. Her açılış ayrı kayıttır.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('episode_unlocks');
    }
};
