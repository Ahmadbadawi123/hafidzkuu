<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Hafalan;

class SiswaAuthController extends Controller
{
    // ================= LOGIN FORM =================
    public function showLogin()
    {
        return view('siswa.login');
    }

    // ================= LOGIN PROSES =================
    public function login(Request $request)
    {
        $request->validate([
            'nis' => 'required'
        ]);

        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()->with('error', 'NIS tidak ditemukan');
        }

        session([
            'siswa_id' => $siswa->id,
            'siswa_nama' => $siswa->nama
        ]);

        return redirect()->route('siswa.dashboard');
    }

    // ================= DASHBOARD =================
   public function dashboard()
{
    $siswaId = session('siswa_id');
    $siswa   = \App\Models\Siswa::find($siswaId);

    $hafalan = \App\Models\Hafalan::where('siswa_id', $siswaId)
                ->orderBy('tanggal', 'desc')
                ->get();

    $totalHafalan = $hafalan->count();
    $rataHafalan  = round($hafalan->avg('nilai') ?? 0, 1);
    $tuntas       = $hafalan->filter(fn($h) => (float)($h->nilai ?? 0) >= 75)->count();
    $lastDate     = $hafalan->first()
                    ? \Carbon\Carbon::parse($hafalan->first()->tanggal)->diffForHumans()
                    : 'Belum ada';

    return view('siswa.dashboard', compact(
        'siswa', 'hafalan', 'totalHafalan', 'rataHafalan', 'tuntas', 'lastDate'
    ));
}
    // ================= LOGOUT =================
    public function logout()
    {
        session()->forget(['siswa_id', 'siswa_nama']);
        return redirect('/login-siswa');
    }
}