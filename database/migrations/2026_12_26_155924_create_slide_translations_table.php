<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slide_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slide_id')->constrained()->cascadeOnDelete();
            $table->foreignId('language_id')->constrained()->restrictOnDelete();
            $table->string('image_url', 2048);
            $table->timestamps();

            $table->unique(['slide_id', 'language_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slide_translations');
    }
};
