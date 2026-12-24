<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            // Bölümün ait olduğu talep. Süper adminin kendi eklediği bölümlerde boş kalır.
            $table->foreignId('content_request_id')->nullable()->after('season_id')
                ->constrained('content_requests')->restrictOnDelete();
            // pending (onay bekliyor), revision (revizyon istendi), approved (onaylandı).
            // Talebe bağlı olmayan bölümlerde boş kalır.
            $table->string('approval_status', 20)->nullable()->after('content_request_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('content_request_id');
            $table->dropColumn('approval_status');
        });
    }
};
