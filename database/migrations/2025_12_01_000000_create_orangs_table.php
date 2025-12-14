<?php

use Illuminate\Database\Migrations\Migration; // Class dasar untuk migration Laravel
use Illuminate\Database\Schema\Blueprint;     // Digunakan untuk mendefinisikan struktur tabel
use Illuminate\Support\Facades\Schema;        // Facade untuk manipulasi database schema

return new class extends Migration              // Anonymous class yang mewarisi Migration
{
    /**
     * Method ini dijalankan saat migration di-*run*
     * php artisan migrate
     */
    public function up()
    {
        Schema::create('orangs', function (Blueprint $table) { // Membuat tabel bernama "orangs"
            
            $table->id();              // Membuat kolom id (BIGINT, AUTO INCREMENT, PRIMARY KEY)
            
            $table->string('nama');    // Kolom nama (VARCHAR 255), wajib diisi
            
            $table->string('alamat')   // Kolom alamat (VARCHAR 255)
                  ->nullable();        // Boleh kosong (NULL)
            
            $table->string('telepon')  // Kolom nomor telepon (VARCHAR 255)
                  ->nullable();        // Boleh kosong (NULL)
            
            $table->timestamps();      // Membuat kolom created_at & updated_at otomatis
        });
    }

    /**
     * Method ini dijalankan saat migration di-*rollback*
     * php artisan migrate:rollback
     */
    public function down()
    {
        Schema::dropIfExists('orangs'); // Menghapus tabel "orangs" jika ada
    }
};
