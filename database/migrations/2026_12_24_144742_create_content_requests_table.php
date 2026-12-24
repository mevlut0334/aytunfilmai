<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained('apps')->restrictOnDelete();
            // Hakkı harcayan geliştirici: uygulamanın sahibi sonradan değişse de iade ona yapılır.
            $table->foreignId('developer_id')->constrained('users')->restrictOnDelete();
            // false: yeni dizi, true: mevcut dizinin devamı.
            $table->boolean('is_continuation')->default(false);
            // Devam talebinde dizi. Dizi silinirse talep kalır, bu alan boşalır.
            $table->foreignId('series_id')->nullable()->constrained('series')->nullOnDelete();
            // Konu / senaryo.
            $table->text('note');
            $table->unsignedInteger('episode_count');
            $table->string('status', 20)->default('processing')->index(); // processing, completed, cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_requests');
    }
};
