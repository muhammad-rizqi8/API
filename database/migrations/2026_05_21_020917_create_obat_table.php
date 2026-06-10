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
        Schema::create('obat', function (Blueprint $table) {
            $table->id('ID_OBAT');
            $table->unsignedBigInteger('ID_JENIS_OBAT');
            $table->string('NAMA_OBAT', 100);
            $table->integer('STOK')->default(0);
            $table->date('EXPIRED_DATE')->nullable();
            $table->decimal('HARGA_JUAL', 10, 2)->default(0);
            $table->decimal('HARGA_BELI', 10, 2)->default(0);
            
            $table->foreign('ID_JENIS_OBAT')->references('ID_JENIS_OBAT')->on('jenis_obat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};
