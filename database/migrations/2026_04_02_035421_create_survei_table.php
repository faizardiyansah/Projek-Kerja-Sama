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
        Schema::create('survei', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('satker');
            $table->string('jenis_kerjasama');
            $table->string('jenis_kerjasama_lainnya')->nullable();
            $table->string('judul_kerjasama');
            $table->text('mitra_kerjasama');
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');
            $table->string('file_path')->nullable();
            $table->string('status')->default('pending'); // approved, rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survei');
    }
};
