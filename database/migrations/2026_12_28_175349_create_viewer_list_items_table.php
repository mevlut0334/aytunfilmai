<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viewer_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained()->restrictOnDelete();
            // Hesap silinince ya da dizi silinince liste kaydı da silinir.
            $table->foreignId('viewer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('series_id')->constrained('series')->cascadeOnDelete();
            $table->timestamps();

            // Aynı dizi listeye iki kez eklenemez.
            $table->unique(['viewer_id', 'series_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viewer_list_items');
    }
};
