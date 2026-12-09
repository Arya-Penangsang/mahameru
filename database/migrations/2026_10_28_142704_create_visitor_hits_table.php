<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_hits', function (Blueprint $table) {
            $table->id();
            $table->date('visited_date')->index();
            $table->string('ip_address')->index();
            $table->text('user_agent')->nullable();
            $table->unsignedInteger('hits_count')->default(1);
            $table->timestamps();

            $table->unique(['visited_date', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_hits');
    }
};
