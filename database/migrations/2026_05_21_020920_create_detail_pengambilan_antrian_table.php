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
        Schema::create('detail_pengambilan_antrian', function (Blueprint $table) {
            $table->id('ID_DETAIL');
            $table->unsignedBigInteger('ID_ANTRIAN');
            $table->unsignedBigInteger('ID_OBAT');
            
            $table->foreign('ID_ANTRIAN')->references('ID_ANTRIAN')->on('antrian_pengambilan_obat')->onDelete('cascade');
            $table->foreign('ID_OBAT')->references('ID_OBAT')->on('obat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pengambilan_antrian');
    }
};
