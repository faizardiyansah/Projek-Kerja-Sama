<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perluas kolom kode_kerjasama dari varchar(10) menjadi varchar(100)
     * agar bisa menampung Nomor Surat Kerja Sama format bebas,
     * contoh: "001/KS/BSKJI/III/2026"
     */
    public function up(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->string('kode_kerjasama', 100)->change();
        });
    }

    public function down(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->string('kode_kerjasama', 10)->change();
        });
    }
};
