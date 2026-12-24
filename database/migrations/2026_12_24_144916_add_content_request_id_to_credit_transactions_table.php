<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('credit_transactions', function (Blueprint $table) {
            // Talep harcaması ve iadesi hangi talebe ait. Elle işlemlerde boş kalır.
            $table->foreignId('content_request_id')->nullable()->after('type')
                ->constrained('content_requests')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('credit_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('content_request_id');
        });
    }
};
