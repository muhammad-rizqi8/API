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
        Schema::create('antrian_pengambilan_obat', function (Blueprint $table) {
            $table->id('ID_ANTRIAN');
            $table->unsignedBigInteger('ID_RESEP')->nullable();
            $table->string('NOMOR_ANTRIAN', 50);
            $table->string('STATUS', 30)->default('MENUNGGU');
            $table->unsignedBigInteger('ID_DOKTER')->nullable();
            
            $table->foreign('ID_RESEP')->references('ID_RESEP')->on('e_resep')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrian_pengambilan_obat');
    }
};
