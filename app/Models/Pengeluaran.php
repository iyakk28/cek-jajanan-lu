<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pengeluaran extends Model
{
    use HasFactory;
    protected $fillable = [
        'tanggal',
        'jumlah',
        'total_harga',
        'deskripsi',
        'jajanan_id',
        'orang_id',
    ];

    public function jajanan()
    {
        return $this->belongsTo(Jajanan::class);
    }
    public function orang()
    {
    return $this->belongsTo(Orang::class);
    }
  
}
