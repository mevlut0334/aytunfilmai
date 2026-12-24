<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            $table->boolean('is_published')->default(false)->after('number');
            $table->boolean('is_premium')->default(false)->after('is_published');
            // İlk yayına alınma zamanı; pasife alınınca silinmez.
            $table->timestamp('published_at')->nullable()->after('is_premium');
        });
    }

    public function down(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            $table->dropColumn(['is_published', 'is_premium', 'published_at']);
        });
    }
};
