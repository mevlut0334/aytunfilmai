<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apps', function (Blueprint $table) {
            // Açıksa talebe teslim edilen bölüm geliştirici onayı beklemeden onaylanır.
            $table->boolean('direct_publish')->default(false)->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('apps', function (Blueprint $table) {
            $table->dropColumn('direct_publish');
        });
    }
};
