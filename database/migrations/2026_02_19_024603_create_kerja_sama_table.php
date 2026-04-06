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
        Schema::create('kerja_sama', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja'); // Nama Balai (e.g., BBSPJI Selulosa)
            $table->string('judul_perjanjian');
            $table->string('jenis_kerja_sama'); // Sertifikasi, Litbang, Pengujian, etc.
            $table->string('nama_mitra'); // Nama mitra/partner
            $table->string('negara_mitra')->default('Indonesia');
            $table->enum('kategori_mitra', ['INDUSTRY', 'UNIVERSITY', 'GOVERNMENT', 'OTHER'])->default('INDUSTRY');
            $table->string('nama_pic'); // Nama PIC / Narahubung Balai
            $table->string('jabatan_pic')->nullable(); // Jabatan PIC
            $table->string('email_pic')->nullable();
            $table->string('telepon_pic')->nullable();
            $table->string('periode_mulai'); // Tahun mulai (e.g., 2023)
            $table->string('periode_selesai'); // Tahun selesai (e.g., 2026)
            $table->enum('status', ['ACTIVE', 'EXPIRED', 'DRAFT'])->default('DRAFT');
            $table->text('keterangan')->nullable();
            $table->string('dokumen_path')->nullable(); // Path to uploaded document
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kerja_sama');
    }
};
