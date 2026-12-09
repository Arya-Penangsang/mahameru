<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->nullable()->index();
            $table->text('informasi')->nullable();
            $table->string('pencipta')->nullable();
            $table->date('tanggal')->nullable()->index();
            $table->foreignId('klasifikasi_id')->nullable()->constrained('klasifikasis')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('level')->default('publik')->index(); // publik, rahasia
            $table->string('status')->default('draft')->index(); // draft, publikasi, sampah
            $table->unsignedBigInteger('viewers_count')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('arsip_viewers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsips')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_viewers');
        Schema::dropIfExists('arsips');
    }
};
