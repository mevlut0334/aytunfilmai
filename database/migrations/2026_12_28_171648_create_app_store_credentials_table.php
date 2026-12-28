<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_store_credentials', function (Blueprint $table) {
            $table->id();
            // Her uygulamanın tek bir mağaza kaydı olur.
            $table->foreignId('app_id')->unique()->constrained()->restrictOnDelete();
            // Android: servis hesabı ortaktır, uygulama başına yalnızca paket adı tutulur.
            // Webhook uygulamayı bu addan bulacağı için benzersizdir.
            $table->string('android_package_name')->nullable()->unique();
            // iOS: App Store Connect bilgileri.
            $table->string('ios_bundle_id')->nullable()->unique();
            $table->string('ios_issuer_id', 100)->nullable();
            $table->string('ios_key_id', 20)->nullable();
            // .p8 anahtarının içeriği, modelde şifrelenerek saklanır.
            $table->text('ios_private_key')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_store_credentials');
    }
};
