<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained()->restrictOnDelete();
            $table->foreignId('viewer_id')->constrained()->cascadeOnDelete();
            $table->integer('amount');
            // ad: reklam ödülü, unlock: bölüm açma
            $table->string('type', 20);
            // AdMob işlem kimliği; aynı reklam iki kez puan veremez.
            $table->string('external_id')->nullable()->unique();
            $table->timestamps();

            // Günlük reklam sayısı ve son reklam zamanı sorguları için.
            $table->index(['viewer_id', 'type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
