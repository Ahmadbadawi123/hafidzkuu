<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nilai;

class NilaiController extends Controller
{
    // tampil data
    public function index()
    {
        $data = Nilai::all();
        return view('admin.nilai.index', compact('data'));
    }

    // simpan data (AJAX)
    public function store(Request $request)
    {
        $nilai = Nilai::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'nilai_doa' => $request->nilai_doa,
            'nilai_tahfidz' => $request->nilai_tahfidz
        ]);

        return response()->json($nilai);
    }

    public function saw()
{
    $data = \App\Models\Nilai::all();

    $maxDoa = $data->max('nilai_doa');
    $maxTahfidz = $data->max('nilai_tahfidz');

    $hasil = [];

    foreach ($data as $d) {

        $rDoa = $d->nilai_doa / ($maxDoa ?: 1);
        $rTahfidz = $d->nilai_tahfidz / ($maxTahfidz ?: 1);

        $nilai = (0.4 * $rDoa) + (0.6 * $rTahfidz);

        $hasil[] = [
            'nama' => $d->nama,
            'nilai' => $nilai
        ];
    }

    // ranking
    usort($hasil, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

    return view('admin.nilai.saw', compact('hasil'));
}
}