<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jajanan extends Model
{
    use HasFactory;

    protected $table = 'jajanans';

    protected $fillable = [
        'nama',
        'jenis',
        'harga',
        'deskripsi',
        'tersedia',
    ];
}
