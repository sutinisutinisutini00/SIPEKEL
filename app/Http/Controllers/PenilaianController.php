<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PenilaianController extends Controller
{
    public function index()
    {
        $penilaians = Penilaian::with('kelas')->latest()->get();
        return view('penilaian.index', compact('penilaians'));
    }

    public function create($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('penilaian.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'     => 'required|exists:kelas,id',
            'skor_lantai'  => 'required|in:0,1',
            'skor_meja'    => 'required|in:0,1',
            'skor_jendela' => 'required|in:0,1',
            'skor_papan'   => 'required|in:0,1',
            'foto'         => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('penilaian', 'public') : null;

        // PERBAIKAN: Menggunakan 'user_id' sesuai file Migration kamu
        Penilaian::create([
            'kelas_id'     => $request->kelas_id,
            'user_id'      => Auth::id(), 
            'skor_lantai'  => $request->skor_lantai,
            'skor_meja'    => $request->skor_meja,
            'skor_jendela' => $request->skor_jendela,
            'skor_papan'   => $request->skor_papan,
            'foto'         => $fotoPath,
            'tanggal'      => now(),
        ]);

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil disimpan!');
    }

    public function exportPDF($id)
    {
        $p = Penilaian::with('kelas')->findOrFail($id);
        
        $imageData = null;
        $path = public_path('storage/' . $p->foto);
        
        if ($p->foto && file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $imageData = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('penilaian.pdf_single', compact('p', 'imageData'));
        
        // Optimasi PDF agar rapi
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('Laporan-' . str_replace(' ', '-', $p->kelas->nama) . '.pdf');
    }

    public function exportExcel($id)
    {
        $p = Penilaian::with('kelas')->findOrFail($id);

        // Membersihkan buffer agar file tidak corrupt
        if (ob_get_contents()) ob_end_clean();

        $filename = "Laporan-Excel-" . str_replace(' ', '-', $p->kelas->nama) . ".xls";

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('penilaian.excel_single', compact('p'));
    }
}