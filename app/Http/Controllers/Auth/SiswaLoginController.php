<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class SiswaLoginController extends Controller
{
    public function form()
    {
        return view('auth.siswa_login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required'
        ]);

        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()->with('error', 'NIS tidak ditemukan');
        }

        if (!Hash::check($request->password, $siswa->password)) {
            return back()->with('error', 'Password salah');
        }

        // simpan session
        Session::put('siswa_id', $siswa->id);
        Session::put('siswa_nama', $siswa->nama);

        return redirect('/siswa/dashboard');
    }

    public function logout()
    {
        Session::forget('siswa_id');
        Session::forget('siswa_nama');

        return redirect('/login-siswa');
    }
}
