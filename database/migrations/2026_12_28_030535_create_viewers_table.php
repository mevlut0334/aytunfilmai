<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viewers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained('apps')->restrictOnDelete();
            $table->string('device_id', 100);
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->foreignId('language_id')->nullable()->constrained('languages')->nullOnDelete();
            $table->timestamps();

            $table->unique(['app_id', 'email']);
            $table->index(['app_id', 'device_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viewers');
    }
};
