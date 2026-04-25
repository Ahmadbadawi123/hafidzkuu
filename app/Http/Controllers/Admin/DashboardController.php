<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Hafalan;

class DashboardController extends Controller
{
    public function index()
{
    $totalSiswa = Siswa::count();
    $totalHafalan = Hafalan::count();

    // ✅ Hitung jumlah kelas unik
    $totalKelas = Siswa::distinct('kelas')->count('kelas');

    $siswa = Siswa::latest()->take(5)->get();

    return view('admin.dashboard', compact(
        'totalSiswa',
        'totalHafalan',
        'totalKelas', // ✅ jangan lupa kirim ke view
        'siswa'
    ));
}
    
}