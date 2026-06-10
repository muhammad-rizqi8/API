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
        Schema::create('detail_resep', function (Blueprint $table) {
            $table->id('ID_DETAIL');
            $table->unsignedBigInteger('ID_OBAT');
            $table->unsignedBigInteger('ID_RESEP');
            $table->string('DOSIS', 50)->nullable();
            $table->string('ATURAN_PAKAI', 50)->nullable();
            $table->integer('JUMLAH')->default(1);
            $table->timestamp('CREATED_AT')->useCurrent();
            $table->timestamp('UPDATED_AT')->useCurrent()->useCurrentOnUpdate();
            
            $table->foreign('ID_OBAT')->references('ID_OBAT')->on('obat')->onDelete('cascade');
            $table->foreign('ID_RESEP')->references('ID_RESEP')->on('e_resep')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_resep');
    }
};
