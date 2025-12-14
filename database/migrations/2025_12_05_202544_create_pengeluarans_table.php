<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal');
            $table->string('jumlah');
            $table->decimal('total_harga', 12, 2);
            $table->text('deskripsi')->nullable();

            // relasi ke tabel jajanans
            $table->foreignId('jajanan_id')
                  ->constrained('jajanans')
                  ->cascadeOnDelete();

            // relasi ke tabel orangs
            $table->foreignId('orang_id')
                  ->constrained('orangs')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('pengeluarans');
    }
};
