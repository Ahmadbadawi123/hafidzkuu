<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hafalan extends Model
{
    use HasFactory;

    protected $fillable = [
    'siswa_id',
    'jenis',
    'surat',
    'teks_doa',
    'ayat_dari',
    'ayat_sampai',
    'nilai',
    'tanggal',
    'naghom',
    'adab',
    'kelancaran',
    'tajwid',
    'makhroj'
];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}