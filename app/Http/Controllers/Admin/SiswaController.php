<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $siswa = Siswa::latest()->get();
        return view('admin.siswa', compact('siswa'));
    }

    // =========================
    // SIMPAN DATA (CREATE)
    // =========================
   public function store(Request $request)
{
    try {

        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis',
            'kelas' => 'required'
        ]);

        // SIMPAN DATA SISWA
        $siswa = Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas
        ]);

        // 🔥 BUAT AKUN LOGIN
       $user = User::create([
    'name' => $request->nama,
    'email' => $request->nis . '@siswa.com',
    'password' => Hash::make($request->nis),
    'role' => 'siswa'
]);

        return response()->json([
            'status' => 'success',
            'message' => 'Siswa + akun login berhasil dibuat'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}

    // =========================
    // EDIT (AMBIL DATA 1)
    // =========================
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data'   => $siswa
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        try {

            $request->validate([
                'nama'  => 'required|string|max:100',
                'nis'   => 'required|string|max:20|unique:siswas,nis,' . $id,
                'kelas' => 'required|string|max:50',
            ]);

            $siswa = Siswa::findOrFail($id);

            $siswa->update([
                'nama'  => $request->nama,
                'nis'   => $request->nis,
                'kelas' => $request->kelas,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil diupdate'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        try {

            $siswa = Siswa::findOrFail($id);
            $siswa->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil dihapus'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}