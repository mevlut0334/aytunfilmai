<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_ad_settings', function (Blueprint $table) {
            $table->id();
            // Her uygulamanın tek bir reklam ayarı kaydı olur.
            $table->foreignId('app_id')->unique()->constrained()->restrictOnDelete();
            // AdMob ödüllü reklam birimi kimlikleri, platforma göre ayrı.
            $table->string('android_rewarded_unit_id', 100)->nullable();
            $table->string('ios_rewarded_unit_id', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_ad_settings');
    }
};
