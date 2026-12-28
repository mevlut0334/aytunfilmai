<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained()->restrictOnDelete();
            $table->foreignId('viewer_id')->constrained()->cascadeOnDelete();
            // android ya da ios
            $table->string('platform', 10);
            $table->string('product_id');
            // Google'da satın alma token'ı, Apple'da ilk işlem kimliği.
            $table->text('purchase_token');
            // Token uzun olabildiği için benzersizlik özeti (SHA-256) üzerinden sağlanır.
            $table->char('token_hash', 64)->unique();
            $table->string('status', 20);
            $table->dateTime('expires_at');
            $table->boolean('auto_renewing')->default(false);
            $table->dateTime('verified_at')->nullable();
            // Google'a onay gönderildiği zaman. Boşsa henüz onaylanmadı.
            $table->dateTime('acknowledged_at')->nullable();
            $table->timestamps();

            // "Bu izleyicinin aktif aboneliği var mı" sorgusu için.
            $table->index(['viewer_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
