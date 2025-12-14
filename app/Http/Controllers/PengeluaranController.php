<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\Jajanan;
use App\Models\Orang;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    // List semua pengeluaran
    public function index()
    {
        $pengeluarans = Pengeluaran::with(['jajanan', 'orang'])->get();
        return view('pengeluarans.index', compact('pengeluarans'));
    }

    // Form tambah pengeluaran
    public function create()
    {
        $jajanans = Jajanan::all();
        $orangs = Orang::all();
        return view('pengeluarans.create', compact('jajanans', 'orangs'));
    }

    // Simpan pengeluaran baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'jajanan_id' => 'required|exists:jajanans,id',
            'orang_id' => 'required|exists:orangs,id',
        ]);

        // Hitung total harga di server
        $jajanan = Jajanan::findOrFail($validatedData['jajanan_id']);
        $validatedData['total_harga'] = $jajanan->harga * $validatedData['jumlah'];

        Pengeluaran::create($validatedData);

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    // Form edit pengeluaran
    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $jajanans = Jajanan::all();
        $orangs = Orang::all();

        return view('pengeluarans.edit', compact('pengeluaran', 'jajanans', 'orangs'));
    }

    // Update pengeluaran
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'jajanan_id' => 'required|exists:jajanans,id',
            'orang_id' => 'required|exists:orangs,id',
        ]);

        // Hitung total harga di server
        $jajanan = Jajanan::findOrFail($validatedData['jajanan_id']);
        $validatedData['total_harga'] = $jajanan->harga * $validatedData['jumlah'];

        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->update($validatedData);

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    // Hapus pengeluaran
    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->delete();

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }

    // Halaman grafik pengeluaran
public function grafik()
{
    $pengeluarans = Pengeluaran::with(['orang', 'jajanan'])->get();
    
    // Gunakan collection methods dengan filter null
    $orangSummary = $pengeluarans
        ->filter(fn($item) => $item->orang) // filter hanya yang punya relasi
        ->groupBy(fn($item) => $item->orang->nama ?? 'Unknown')
        ->map(fn($group) => $group->sum('total_harga'))
        ->toArray();
    
    $jajananSummary = $pengeluarans
        ->filter(fn($item) => $item->jajanan)
        ->groupBy(fn($item) => $item->jajanan->nama ?? 'Unknown')
        ->map(fn($group) => $group->sum('total_harga'))
        ->toArray();
    
    return view('pengeluarans.grafik', compact(
        'pengeluarans',
        'orangSummary',
        'jajananSummary'
    ));
}
}