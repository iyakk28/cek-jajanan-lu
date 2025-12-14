<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jajanan;
use App\Models\Pengeluaran;
use App\Models\Orang;   // ⬅️ Tambahkan ini

class DashboardController extends Controller
{
    public function index()
    {
        $totalJajanan = Jajanan::count();
        $totalPengeluaran = Pengeluaran::count();
        $totalOrang = Orang::count();   // ⬅️ Hitung total orang

        return view('dashboard.index')
            ->with('totalJajanan', $totalJajanan)
            ->with('totalPengeluaran', $totalPengeluaran)
            ->with('totalOrang', $totalOrang);   // ⬅️ Kirim ke view
    }
}
