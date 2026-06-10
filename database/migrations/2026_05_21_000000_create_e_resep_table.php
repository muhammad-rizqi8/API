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
        Schema::create('e_resep', function (Blueprint $table) {
            $table->id('ID_RESEP');
            $table->unsignedBigInteger('ID_ANTRIAN')->nullable();
            $table->unsignedBigInteger('ID_RM')->nullable();
            $table->unsignedBigInteger('ID_DOKTER')->nullable();
            $table->unsignedBigInteger('ID_PASIEN')->nullable();
            $table->text('CATATAN_TAMBAHAN')->nullable();
            $table->string('STATUS_RESEP', 30)->default('AKTIF');
            $table->string('FOTO')->nullable(); // Field untuk foto resep
            $table->timestamp('CREATED_AT')->useCurrent();
            $table->timestamp('UPDATED_AT')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_resep');
    }
};
