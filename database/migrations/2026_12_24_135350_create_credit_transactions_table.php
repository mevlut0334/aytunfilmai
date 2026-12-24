<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            // Hareketi olan geliştirici silinemez, kayıtlar kaybolmaz.
            $table->foreignId('developer_id')->constrained('users')->restrictOnDelete();
            // Artı: ekleme, eksi: düşme.
            $table->integer('amount');
            $table->string('type', 20); // purchase, manual, request
            $table->string('note', 500)->nullable();
            // İşlemi yapan süper admin silinirse hareket kalır, bu alan boşalır.
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_transactions');
    }
};
