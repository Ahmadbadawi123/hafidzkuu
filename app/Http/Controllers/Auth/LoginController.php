<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;

class LoginController extends Controller
{
    // FORM LOGIN
    public function formLogin()
    {
        return view('login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $login = $request->login;
        $password = $request->password;

        // =========================
        // 1. LOGIN ADMIN (EMAIL)
        // =========================
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {

            if (Auth::attempt(['email' => $login, 'password' => $password])) {

                $request->session()->regenerate();

                if (Auth::user()->role === 'admin') {
                    return redirect('admin/dashboard');
                }

                Auth::logout();
                return back()->with('error', 'Akses bukan admin!');
            }
        }

        // =========================
        // 2. LOGIN SISWA (NIS)
        // =========================
        else {

            $siswa = Siswa::where('nis', $login)->first();

            // 🔥 password sementara = NIS
            if ($siswa && $password == $siswa->nis) {

                session([
                    'siswa_id' => $siswa->id,
                    'siswa_nama' => $siswa->nama
                ]);

                return redirect('/siswa/dashboard');
            }
        }

        return back()->with('error', 'Email / NIS atau password salah!');
    }

    // LOGOUT ADMIN
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}