<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('penulis')->nullable();
            $table->string('ilustrator')->nullable();
            $table->string('penerbit')->default('Balai Bahasa Provinsi Sumatera Barat');
            $table->string('dikeluarkan_oleh')->default('Balai Bahasa Provinsi Sumatera Barat');
            $table->string('tahun', 10)->index();
            $table->string('isbn', 50)->nullable();
            $table->text('sinopsis')->nullable();
            $table->string('sampul')->nullable();
            $table->string('file_pdf')->nullable();
            $table->string('tautan_eksternal')->nullable();
            $table->unsignedInteger('jumlah_dibaca')->default(0);
            $table->boolean('tampil')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
