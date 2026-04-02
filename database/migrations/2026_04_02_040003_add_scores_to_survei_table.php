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
        Schema::table('survei', function (Blueprint $table) {
            // Dimensi Dampak (6 Pertanyaan)
            $table->tinyInteger('dampak_1')->after('tanggal_akhir')->nullable();
            $table->tinyInteger('dampak_2')->after('dampak_1')->nullable();
            $table->tinyInteger('dampak_3')->after('dampak_2')->nullable();
            $table->tinyInteger('dampak_4')->after('dampak_3')->nullable();
            $table->tinyInteger('dampak_5')->after('dampak_4')->nullable();
            $table->tinyInteger('dampak_6')->after('dampak_5')->nullable();

            // Dimensi Efektivitas (4 Pertanyaan)
            $table->tinyInteger('efektivitas_1')->after('dampak_6')->nullable();
            $table->tinyInteger('efektivitas_2')->after('efektivitas_1')->nullable();
            $table->tinyInteger('efektivitas_3')->after('efektivitas_2')->nullable();
            $table->tinyInteger('efektivitas_4')->after('efektivitas_3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survei', function (Blueprint $table) {
            //
        });
    }
};
