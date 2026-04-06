<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom negara_mitra ke tabel kerja_sama dan pengajuan_kerja_sama
     */
    public function up(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->string('negara_mitra', 100)->nullable()->default('Indonesia')->after('jenis_pihak');
        });

        Schema::table('pengajuan_kerja_sama', function (Blueprint $table) {
            $table->string('negara_mitra', 100)->nullable()->default('Indonesia')->after('jenis_pihak');
        });
    }

    public function down(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->dropColumn('negara_mitra');
        });

        Schema::table('pengajuan_kerja_sama', function (Blueprint $table) {
            $table->dropColumn('negara_mitra');
        });
    }
};
