<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lampirans', function (Blueprint $table) {
            $table->index('file_size', 'lampirans_file_size_idx');
            $table->index(['arsip_id', 'file_size'], 'lampirans_arsip_file_size_idx');
        });

        Schema::table('arsips', function (Blueprint $table) {
            $table->index(['status', 'level', 'tanggal'], 'arsips_status_level_tanggal_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lampirans', function (Blueprint $table) {
            $table->dropIndex('lampirans_file_size_idx');
            $table->dropIndex('lampirans_arsip_file_size_idx');
        });

        Schema::table('arsips', function (Blueprint $table) {
            $table->dropIndex('arsips_status_level_tanggal_idx');
        });
    }
};
