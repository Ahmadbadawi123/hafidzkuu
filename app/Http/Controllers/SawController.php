<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Hafalan;

class SawController extends Controller
{
    // Bobot kriteria — total harus = 1.00
    private array $bobot = [
        'naghom'     => 0.20,
        'adab'       => 0.20,
        'kelancaran' => 0.25,
        'tajwid'     => 0.20,
        'makhroj'    => 0.15,
    ];

    public function laporan()
    {
        // STEP 1: Ambil semua siswa beserta hafalannya
        $siswas = Siswa::with('hafalans')->get();

        // STEP 2: Hitung rata-rata nilai per siswa
        $data = [];
        foreach ($siswas as $siswa) {
            $hafalans = $siswa->hafalans;

            // Lewati siswa yang belum punya hafalan
            if ($hafalans->isEmpty()) continue;

            $data[] = [
                'id'         => $siswa->id,
                'nama'       => $siswa->nama,
                'kelas'      => $siswa->kelas,
                'naghom'     => round($hafalans->avg('naghom'), 2),
                'adab'       => round($hafalans->avg('adab'), 2),
                'kelancaran' => round($hafalans->avg('kelancaran'), 2),
                'tajwid'     => round($hafalans->avg('tajwid'), 2),
                'makhroj'    => round($hafalans->avg('makhroj'), 2),
            ];
        }

        // STEP 3: Cari nilai MAX tiap kriteria untuk normalisasi
        $maxKriteria = [];
        foreach (array_keys($this->bobot) as $k) {
            $maxKriteria[$k] = max(array_column($data, $k)) ?: 1;
        }

        // STEP 4: Normalisasi & hitung Vi
        foreach ($data as &$row) {
            $vi = 0;
            foreach ($this->bobot as $k => $w) {
                $rij = $row[$k] / $maxKriteria[$k]; // normalisasi benefit
                $vi += $w * $rij;
            }
            $row['nilai'] = round($vi, 4);
        }
        unset($row);

        // STEP 5: Urutkan dari Vi tertinggi
        usort($data, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

        return view('laporan-saw', ['data' => $data]);
    }
}