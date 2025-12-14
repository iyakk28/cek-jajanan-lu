<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orang extends Model
{
    protected $fillable = ['nama','alamat','telepon'];

    public function pengeluarans()
    {
        return $this->hasMany(Pengeluaran::class);
    }
}
