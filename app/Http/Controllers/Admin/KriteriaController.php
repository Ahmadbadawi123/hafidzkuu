<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::all();
        $siswa = Siswa::all();

        return view('admin.kriteria.index', compact('kriteria', 'siswa'));
    }

    public function store(Request $request)
    {
        Kriteria::create($request->all());
        return back()->with('success', 'Kriteria berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $k = Kriteria::findOrFail($id);
        $k->update($request->all());

        return back()->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        Kriteria::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}