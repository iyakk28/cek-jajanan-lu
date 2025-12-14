<?php

namespace App\Http\Controllers;          // Namespace controller Laravel

use App\Models\Orang;                    // Memanggil model Orang
use Illuminate\Http\Request;             // Digunakan untuk menangani request HTTP

class OrangController extends Controller // Controller untuk CRUD data orang
{
    // Menampilkan daftar data orang
    public function index()
    {
        $orangs = Orang::latest()         // Mengambil data orang terbaru
                        ->paginate(10);   // Membatasi 10 data per halaman

        return view('orang.index',        // Menampilkan view orang/index.blade.php
                    compact('orangs'));  // Mengirim data $orangs ke view
    }

    // Menampilkan form tambah data orang
    public function create()
    {
        return view('orang.create');      // Menampilkan form tambah data
    }

    // Menyimpan data orang ke database
    public function store(Request $request)
    {
        $request->validate([              // Validasi input dari form
            'nama' => 'required'           // Field nama wajib diisi
        ]);

        Orang::create($request->all());   // Menyimpan semua data request ke database

        return redirect()                 // Redirect ke halaman index
            ->route('orangs.index')       // Menggunakan route bernama orangs.index
            ->with('success',             // Mengirim pesan sukses ke session
                   'Data orang berhasil ditambah');
    }

    // Menampilkan form edit data orang
    public function edit(Orang $orang)
    {
        return view('orang.edit',          // Menampilkan view edit
                    compact('orang'));    // Mengirim data orang yang dipilih
    }

    // Mengupdate data orang di database
    public function update(Request $request, Orang $orang)
    {
        $orang->update($request->all());  // Update data orang berdasarkan input form

        return redirect()                 // Redirect kembali ke index
            ->route('orangs.index')
            ->with('success',             // Pesan sukses
                   'Data orang berhasil diupdate');
    }

    // Menghapus data orang
    public function destroy(Orang $orang)
    {
        $orang->delete();                 // Menghapus data orang dari database

        return redirect()                 // Redirect ke halaman index
            ->route('orangs.index')
            ->with('success',             // Pesan sukses
                   'Data orang berhasil dihapus');
    }
}
