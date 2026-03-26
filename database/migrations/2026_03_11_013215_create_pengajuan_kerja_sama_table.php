<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_kerja_sama', function (Blueprint $table) {
            $table->id();

            // Siapa yang mengajukan
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Data Kerja Sama (sama dengan tabel kerja_sama)
            $table->string('balai')->nullable();
            $table->text('judul_perjanjian');
            $table->string('para_pihak')->nullable();
            $table->string('jenis_pihak', 100)->nullable();
            $table->string('ruang_lingkup')->nullable();
            $table->string('ruang_lingkup_umum')->nullable();
            $table->string('tanggal_penandatangan_raw')->nullable();
            $table->date('tanggal_penandatangan')->nullable();
            $table->string('durasi_asli', 100)->nullable();
            $table->string('durasi_perjanjian', 100)->nullable();
            $table->integer('durasi_bulan')->nullable();
            $table->date('tanggal_akhir')->nullable();
            $table->string('proses_pelaksanaan')->nullable();
            $table->string('status', 100)->nullable(); // status kerja sama: AKTIF, Penjajakan, dll
            $table->string('status_in_progress')->nullable(); // sub-status: Penjajakan, Rapat Kedua, dll
            $table->text('kendala')->nullable();
            $table->text('link')->nullable();
            $table->text('catatan_pengaju')->nullable(); // keterangan dari member

            // Status approval oleh admin
            $table->enum('status_pengajuan', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_kerja_sama');
    }
};
