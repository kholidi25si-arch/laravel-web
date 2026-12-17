<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // bersihkan tabel setengah jadi dari migrate yang gagal
        Schema::dropIfExists('layanan_images');

        Schema::create('layanan_images', function (Blueprint $table) {
            $table->id();
            // harus unsignedInteger karena layanan_klinik.layanan_id dibuat dengan increments()
            $table->unsignedInteger('layanan_id');
            $table->foreign('layanan_id')->references('layanan_id')->on('layanan_klinik')->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_images');
    }
};
