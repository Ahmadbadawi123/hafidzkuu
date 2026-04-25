<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Hafalan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ===============================
    // DATA SISWA
    // ===============================
    public function siswa()
    {
        $siswa = Siswa::all();
        return view('admin.laporan.siswa', compact('siswa'));
    }

    // ===============================
    // PDF DATA SISWA
    // ===============================
    public function siswaPdf()
    {
        $siswa = Siswa::all();
        $pdf = Pdf::loadView('admin.laporan.siswa_pdf', compact('siswa'));
        return $pdf->download('laporan_siswa.pdf');
    }

    // ===============================
    // DATA UJIAN
    // ===============================
    public function ujian()
    {
        $hafalan = Hafalan::with('siswa')
            ->whereHas('siswa')
            ->get();

        return view('admin.laporan.ujian', compact('hafalan'));
    }

    // ===============================
    // PDF UJIAN
    // ===============================
    public function ujianPdf()
    {
        $hafalan = Hafalan::with('siswa')
            ->whereHas('siswa')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.ujian_pdf', compact('hafalan'));
        return $pdf->download('laporan_ujian.pdf');
    }

    // ===============================
    // SAW (RANKING)
    // ===============================
    public function saw()
{
    // STEP 1: Ambil hafalan, group per siswa
    $data = Hafalan::with('siswa')
        ->whereHas('siswa')
        ->get()
        ->groupBy('siswa_id');

    // STEP 2: Cari nilai MAX tiap kriteria (untuk normalisasi)
    $max = [
        'naghom'     => Hafalan::max('naghom')     ?: 1,
        'adab'       => Hafalan::max('adab')       ?: 1,
        'kelancaran' => Hafalan::max('kelancaran') ?: 1,
        'tajwid'     => Hafalan::max('tajwid')     ?: 1,
        'makhroj'    => Hafalan::max('makhroj')    ?: 1,
    ];

    // STEP 3: Bobot tiap kriteria (total = 1.00)
    $bobot = [
        'naghom'     => 0.20,
        'adab'       => 0.20,
        'kelancaran' => 0.25,
        'tajwid'     => 0.20,
        'makhroj'    => 0.15,
    ];

    $hasil = [];

    foreach ($data as $items) {

        $siswa = $items->first()->siswa;
        if (!$siswa) continue;

        // STEP 4: Rata-rata nilai tiap kriteria per siswa
        $avg = [
            'naghom'     => round($items->avg('naghom')     ?? 0, 2),
            'adab'       => round($items->avg('adab')       ?? 0, 2),
            'kelancaran' => round($items->avg('kelancaran') ?? 0, 2),
            'tajwid'     => round($items->avg('tajwid')     ?? 0, 2),
            'makhroj'    => round($items->avg('makhroj')    ?? 0, 2),
        ];

        // STEP 5: Hitung Vi = sum(bobot * normalisasi)
        $vi = 0;
        foreach ($bobot as $k => $w) {
            $vi += $w * ($avg[$k] / $max[$k]);
        }

        $hasil[] = [
            'nama'       => $siswa->nama,
            'kelas'      => $siswa->kelas,
            'naghom'     => $avg['naghom'],
            'adab'       => $avg['adab'],
            'kelancaran' => $avg['kelancaran'],
            'tajwid'     => $avg['tajwid'],
            'makhroj'    => $avg['makhroj'],
            'nilai'      => round($vi, 4),
        ];
    }

    // STEP 6: Urutkan dari Vi tertinggi
    usort($hasil, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

    return view('admin.laporan.saw', compact('hasil'));
}

    // ===============================
    // RAPOR (FIX TOTAL)
    // ===============================
    public function rapor($id)
    {
        $siswa = Siswa::findOrFail($id);

        // 🔥 ambil semua (doa + surat)
        $hafalan = Hafalan::where('siswa_id', $id)->get();

        // 🔥 rata-rata
        $avg = [
            'naghom' => $hafalan->avg('naghom') ?? 0,
            'adab' => $hafalan->avg('adab') ?? 0,
            'kelancaran' => $hafalan->avg('kelancaran') ?? 0,
            'tajwid' => $hafalan->avg('tajwid') ?? 0,
            'makhroj' => $hafalan->avg('makhroj') ?? 0,
        ];

        $nilaiAkhir = array_sum($avg) / 5;

        return view('admin.laporan.rapor', compact(
            'siswa',
            'hafalan',
            'avg',
            'nilaiAkhir'
        ));
    }

    public function pilihRapor()
{
    $siswa = \App\Models\Siswa::all();
    return view('admin.laporan.pilih.rapor', compact('siswa'));
}

    // ===============================
    // PDF RAPOR
    // ===============================
    public function raporPdf($id)
    {
        $siswa = Siswa::findOrFail($id);

        $hafalan = Hafalan::where('siswa_id', $id)->get();

        $pdf = Pdf::loadView('admin.laporan.rapor_pdf', compact('siswa', 'hafalan'));

        return $pdf->download('rapor_' . $siswa->nama . '.pdf');
    }
}