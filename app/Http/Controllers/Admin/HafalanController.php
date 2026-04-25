<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hafalan;
use App\Models\Siswa;
use App\Models\Doa;

class HafalanController extends Controller
{
    public function index()
    {
        $siswa   = Siswa::all();
        $doaList = Doa::all();

        $hafalan = Hafalan::with('siswa')
            ->whereHas('siswa')
            ->latest()
            ->get();

        return view('admin.hafalan.index', compact('siswa', 'doaList', 'hafalan'));
    }

    public function store(Request $request)
    {
        try {

            if ($request->jenis === 'surat') {

                $request->validate([
                    'siswa_id'    => 'required|exists:siswas,id',
                    'surat_surat' => 'required|string',
                    'ayat_dari'   => 'required|numeric|min:1',
                    'ayat_sampai' => 'required|numeric|min:1',
                    'tanggal_surat' => 'required|date',
                    // FIX 1: nilai bersifat opsional, default 0 jika kosong
                    'naghom_surat'     => 'nullable|numeric|min:0|max:100',
                    'adab_surat'       => 'nullable|numeric|min:0|max:100',
                    'kelancaran_surat' => 'nullable|numeric|min:0|max:100',
                    'tajwid_surat'     => 'nullable|numeric|min:0|max:100',
                    'makhroj_surat'    => 'nullable|numeric|min:0|max:100',
                    'nilai_surat'      => 'nullable|numeric|min:0|max:100',
                ]);

                // FIX 2: hitung rata-rata otomatis jika nilai_surat kosong
                $nilaiAspek = [
                    $request->naghom_surat     ?? 0,
                    $request->adab_surat        ?? 0,
                    $request->kelancaran_surat  ?? 0,
                    $request->tajwid_surat      ?? 0,
                    $request->makhroj_surat     ?? 0,
                ];
                $nilaiAkhir = $request->filled('nilai_surat')
                    ? (float) $request->nilai_surat
                    : round(array_sum($nilaiAspek) / 5, 2);

                Hafalan::create([
                    'siswa_id'    => $request->siswa_id,
                    'jenis'       => 'surat',
                    'surat'       => $request->surat_surat,
                    'ayat_dari'   => $request->ayat_dari,
                    'ayat_sampai' => $request->ayat_sampai,
                    // FIX 2: gunakan nama field unik per jenis
                    'naghom'      => $request->naghom_surat     ?? 0,
                    'adab'        => $request->adab_surat        ?? 0,
                    'kelancaran'  => $request->kelancaran_surat  ?? 0,
                    'tajwid'      => $request->tajwid_surat      ?? 0,
                    'makhroj'     => $request->makhroj_surat     ?? 0,
                    'nilai'       => $nilaiAkhir,
                    'tanggal'     => $request->tanggal_surat,
                ]);

            } elseif ($request->jenis === 'doa') {

                $request->validate([
                    'siswa_id'    => 'required|exists:siswas,id',
                    'tanggal_doa' => 'required|date',
                    'naghom_doa'     => 'nullable|numeric|min:0|max:100',
                    'adab_doa'       => 'nullable|numeric|min:0|max:100',
                    'kelancaran_doa' => 'nullable|numeric|min:0|max:100',
                    'tajwid_doa'     => 'nullable|numeric|min:0|max:100',
                    'makhroj_doa'    => 'nullable|numeric|min:0|max:100',
                ]);

                $doaTerpilih = [];
                if (is_array($request->doa_hafal) && count($request->doa_hafal)) {
                    $doaTerpilih = Doa::whereIn('id', $request->doa_hafal)
                        ->pluck('nama_doa')
                        ->toArray();
                }

                $nilaiAspek = [
                    $request->naghom_doa     ?? 0,
                    $request->adab_doa        ?? 0,
                    $request->kelancaran_doa  ?? 0,
                    $request->tajwid_doa      ?? 0,
                    $request->makhroj_doa     ?? 0,
                ];
                $nilaiAkhir = round(array_sum($nilaiAspek) / 5, 2);

                Hafalan::create([
                    'siswa_id'   => $request->siswa_id,
                    'jenis'      => 'doa',
                    'teks_doa'   => implode(', ', $doaTerpilih),
                    'naghom'     => $request->naghom_doa     ?? 0,
                    'adab'       => $request->adab_doa        ?? 0,
                    'kelancaran' => $request->kelancaran_doa  ?? 0,
                    'tajwid'     => $request->tajwid_doa      ?? 0,
                    'makhroj'    => $request->makhroj_doa     ?? 0,
                    'nilai'      => $nilaiAkhir,
                    'tanggal'    => $request->tanggal_doa,
                ]);

            } else {
                return redirect()->back()->with('error', 'Jenis hafalan tidak valid.');
            }

            return redirect()->back()->with('success', 'Data hafalan berhasil disimpan.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Periksa kembali isian form.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $hafalan = Hafalan::findOrFail($id);
        $siswa   = Siswa::all();
        $doaList = Doa::all();

        return view('admin.hafalan.edit', compact('hafalan', 'siswa', 'doaList'));
    }

    public function update(Request $request, $id)
    {
        try {
            $hafalan = Hafalan::findOrFail($id);

            if ($request->jenis === 'surat') {

                $nilaiAspek = [
                    $request->naghom_surat     ?? 0,
                    $request->adab_surat        ?? 0,
                    $request->kelancaran_surat  ?? 0,
                    $request->tajwid_surat      ?? 0,
                    $request->makhroj_surat     ?? 0,
                ];
                $nilaiAkhir = $request->filled('nilai_surat')
                    ? (float) $request->nilai_surat
                    : round(array_sum($nilaiAspek) / 5, 2);

                $hafalan->update([
                    'surat'       => $request->surat_surat,
                    'ayat_dari'   => $request->ayat_dari,
                    'ayat_sampai' => $request->ayat_sampai,
                    'naghom'      => $request->naghom_surat     ?? 0,
                    'adab'        => $request->adab_surat        ?? 0,
                    'kelancaran'  => $request->kelancaran_surat  ?? 0,
                    'tajwid'      => $request->tajwid_surat      ?? 0,
                    'makhroj'     => $request->makhroj_surat     ?? 0,
                    'nilai'       => $nilaiAkhir,
                    'tanggal'     => $request->tanggal_surat,
                ]);

            } else {

                $doaTerpilih = [];
                if (is_array($request->doa_hafal) && count($request->doa_hafal)) {
                    $doaTerpilih = Doa::whereIn('id', $request->doa_hafal)
                        ->pluck('nama_doa')
                        ->toArray();
                }

                $nilaiAspek = [
                    $request->naghom_doa     ?? 0,
                    $request->adab_doa        ?? 0,
                    $request->kelancaran_doa  ?? 0,
                    $request->tajwid_doa      ?? 0,
                    $request->makhroj_doa     ?? 0,
                ];

                $hafalan->update([
                    'teks_doa'   => implode(', ', $doaTerpilih),
                    'naghom'     => $request->naghom_doa     ?? 0,
                    'adab'       => $request->adab_doa        ?? 0,
                    'kelancaran' => $request->kelancaran_doa  ?? 0,
                    'tajwid'     => $request->tajwid_doa      ?? 0,
                    'makhroj'    => $request->makhroj_doa     ?? 0,
                    'nilai'      => round(array_sum($nilaiAspek) / 5, 2),
                    'tanggal'    => $request->tanggal_doa,
                ]);
            }

            return redirect()->route('hafalan.index')->with('success', 'Data berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        Hafalan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    // ═══════════════════════════════════════
    // SAW — Simple Additive Weighting
    // ═══════════════════════════════════════
    public function saw()
    {
        $data = Hafalan::with('siswa')->whereHas('siswa')->get();

        if ($data->isEmpty()) {
            return view('admin.hafalan.saw', ['ranking' => []]);
        }

        $bobot = [
            'naghom'     => 0.20,
            'adab'        => 0.20,
            'kelancaran'  => 0.25,
            'tajwid'      => 0.20,
            'makhroj'     => 0.15,
        ];

        // FIX 3: pastikan max tidak 0 untuk menghindari division by zero
        $max = [
            'naghom'    => max($data->max('naghom'),    1),
            'adab'       => max($data->max('adab'),       1),
            'kelancaran' => max($data->max('kelancaran'), 1),
            'tajwid'     => max($data->max('tajwid'),     1),
            'makhroj'    => max($data->max('makhroj'),    1),
        ];

        $ranking = [];

        foreach ($data as $item) {

            // Normalisasi benefit: r_ij = x_ij / max(x_j)
            $r = [
                'naghom'    => $item->naghom    / $max['naghom'],
                'adab'       => $item->adab       / $max['adab'],
                'kelancaran' => $item->kelancaran / $max['kelancaran'],
                'tajwid'     => $item->tajwid     / $max['tajwid'],
                'makhroj'    => $item->makhroj    / $max['makhroj'],
            ];

            // Vi = Σ Wj × rij
            $vi = ($r['naghom']    * $bobot['naghom'])
                + ($r['adab']       * $bobot['adab'])
                + ($r['kelancaran'] * $bobot['kelancaran'])
                + ($r['tajwid']     * $bobot['tajwid'])
                + ($r['makhroj']    * $bobot['makhroj']);

            // FIX 4: sertakan semua nilai aspek agar tampil di laporan
            $ranking[] = [
                'nama'       => $item->siswa->nama  ?? '-',
                'kelas'      => $item->siswa->kelas ?? '-',
                'naghom'     => $item->naghom,
                'adab'        => $item->adab,
                'kelancaran'  => $item->kelancaran,
                'tajwid'      => $item->tajwid,
                'makhroj'     => $item->makhroj,
                // Nilai normalisasi (opsional, untuk debug)
                'r_naghom'    => round($r['naghom'],    4),
                'r_adab'       => round($r['adab'],       4),
                'r_kelancaran' => round($r['kelancaran'], 4),
                'r_tajwid'     => round($r['tajwid'],     4),
                'r_makhroj'    => round($r['makhroj'],    4),
                // Nilai preferensi Vi
                'nilai'       => round($vi, 4),
            ];
        }

        // Urutkan descending berdasarkan Vi
        usort($ranking, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

        return view('admin.hafalan.saw', compact('ranking'));
    }
}