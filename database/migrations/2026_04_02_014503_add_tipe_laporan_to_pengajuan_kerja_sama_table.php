<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_kerja_sama', function (Blueprint $table) {
            $table->string('tipe_laporan')->default('mou')->after('user_id'); // 'mou' or 'rapat'
            $table->string('pj')->nullable()->after('judul_perjanjian');
            $table->text('detail_kegiatan')->nullable()->after('pj');
        });

        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->string('tipe_laporan')->default('mou')->after('kode_kerjasama');
            $table->string('pj')->nullable()->after('judul_perjanjian');
            $table->text('detail_kegiatan')->nullable()->after('pj');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_kerja_sama', function (Blueprint $table) {
            $table->dropColumn(['tipe_laporan', 'pj', 'detail_kegiatan']);
        });

        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->dropColumn(['tipe_laporan', 'pj', 'detail_kegiatan']);
        });
    }
};
