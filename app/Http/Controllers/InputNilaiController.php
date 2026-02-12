<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class InputNilaiController extends Controller
{
    public function create($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('penilaian.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $total = $request->skor_lantai + $request->skor_meja + $request->skor_jendela;
        
        Penilaian::create([
            'kelas_id' => $request->kelas_id,
            'skor_lantai' => $request->skor_lantai,
            'skor_meja' => $request->skor_meja,
            'skor_jendela' => $request->skor_jendela,
            'total_skor' => $total,
        ]);

        return redirect()->route('dashboard')->with('success', 'Nilai Berhasil Disimpan!');
    }
}