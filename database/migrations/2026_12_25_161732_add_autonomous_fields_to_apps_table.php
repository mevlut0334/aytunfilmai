<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apps', function (Blueprint $table) {
            $table->boolean('is_autonomous')->default(false)->after('direct_publish');
            // Haftalık bölüm sayısı (1–70).
            $table->unsignedTinyInteger('autonomous_weekly_count')->nullable()->after('is_autonomous');
            $table->text('autonomous_note')->nullable()->after('autonomous_weekly_count');
            // 7 günlük döngünün 1. günü.
            $table->date('autonomous_cycle_started_at')->nullable()->after('autonomous_note');
            // Döngüde kalan bölüm; süper admin elle yönetir.
            $table->unsignedTinyInteger('autonomous_remaining')->default(0)->after('autonomous_cycle_started_at');
        });
    }

    public function down(): void
    {
        Schema::table('apps', function (Blueprint $table) {
            $table->dropColumn([
                'is_autonomous',
                'autonomous_weekly_count',
                'autonomous_note',
                'autonomous_cycle_started_at',
                'autonomous_remaining',
            ]);
        });
    }
};
