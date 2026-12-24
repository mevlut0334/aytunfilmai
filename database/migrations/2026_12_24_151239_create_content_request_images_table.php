<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_request_images', function (Blueprint $table) {
            $table->id();
            // Talep silinirse görsel kayıtları da silinir.
            $table->foreignId('content_request_id')->constrained('content_requests')->cascadeOnDelete();
            $table->string('type', 20); // character, environment
            // Senaryodaki karakter ya da ortam adı.
            $table->string('name', 100);
            // Özel diskteki dosya yolu, herkese açık değildir.
            $table->string('path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_request_images');
    }
};
