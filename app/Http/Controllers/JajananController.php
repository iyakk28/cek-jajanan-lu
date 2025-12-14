<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jajanan;
use App\Models\Pengeluaran;


class JajananController extends Controller
{
    public function index()
    {
        $jajanans = Jajanan::paginate(10);
        return view('jajanans.index', compact('jajanans'));
    }

    public function create()
    {
        return view('jajanans.create');
    }

    public function store(Request $request)
    {
        $validatedata = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'tersedia' => 'required|boolean',
        ]);

        $Jajanans=Jajanan::create($validatedata);

        return redirect()->route('jajanans.index')
                         ->with('success', 'Jajanan created successfully.');
    }

    public function edit($id)
    {
        $jajanan = Jajanan::findOrFail($id);
        return view('jajanans.edit', compact('jajanan'));
    }

    public function update(Request $request, $id)
    {
        $validatedata=$request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'tersedia' => 'required|boolean',
        ]);

        $jajanan = Jajanan::findOrFail($id);
        $jajanan->update($validatedata);

        return redirect()->route('jajanans.index')
                         ->with('success', 'Jajanan updated successfully.');
    }

    public function destroy($id)
    {
        $jajanan = Jajanan::findOrFail($id);
        $jajanan->delete();

        return redirect()->route('jajanans.index')
                         ->with('success', 'Jajanan deleted successfully.');
    }

     public function grafik()
{
    $pengeluarans = Pengeluaran::with(['orang', 'jajanan'])
        ->orderBy('tanggal')
        ->get();

    // Agregasi data per orang
    $orangSummary = $pengeluarans->groupBy('orang.nama')->map(function ($group) {
        return $group->sum('total_harga');
    })->toArray();

    // Agregasi data per jajanan
    $jajananSummary = $pengeluarans->groupBy('jajanan.nama')->map(function ($group) {
        return $group->sum('total_harga');
    })->toArray();

    return view('pengeluaran.grafik', compact(
        'pengeluarans',
        'orangSummary',
        'jajananSummary'
    ));
}
}
