<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Wajib install: composer require barryvdh/laravel-dompdf

class KelasController extends Controller
{
    /**
     * DASHBOARD UTAMA
     */
    public function dashboard()
    {
        $totalKelas = Kelas::count();
        $kelasDinilai = Penilaian::whereDate('created_at', Carbon::today())->count();
        
        $dataKelas = Kelas::with(['penilaians' => function($q) {
            $q->latest();
        }])->get();

        $grafikMingguan = Penilaian::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('AVG(skor) as rata_rata')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->get();

        $labels = $grafikMingguan->map(fn($d) => Carbon::parse($d->tanggal)->translatedFormat('l'));
        $skors = $grafikMingguan->pluck('rata_rata');

        return view('dashboard', compact('totalKelas', 'kelasDinilai', 'dataKelas', 'labels', 'skors'));
    }

    /**
     * FITUR EXPORT PDF (Bab 6.2 Laporan)
     */
    public function exportPDF()
    {
        $penilaians = Penilaian::with('kelas', 'user')->latest()->get();
        
        // Memanggil view khusus untuk format PDF
        $pdf = Pdf::loadView('penilaian.export_pdf', compact('penilaians'));
        
        return $pdf->download('laporan-kebersihan-' . now()->format('d-m-Y') . '.pdf');
    }

    /**
     * DAFTAR KELAS & RIWAYAT
     */
    public function index()
    {
        $kelases = Kelas::with(['penilaians' => function($q) {
                $q->latest();
            }])
            ->orderBy('nama')
            ->get();

        return view('kelas.index', compact('kelases'));
    }

    public function history()
    {
        $penilaians = Penilaian::with('kelas')->latest()->get();
        return view('penilaian.history', compact('penilaians'));
    }

    public function create() { return view('kelas.create'); }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|unique:kelas,nama']);
        Kelas::create(['nama' => $request->nama]);
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255|unique:kelas,nama,' . $id]);
        $kelas = Kelas::findOrFail($id);
        $kelas->update(['nama' => $request->nama]);
        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diupdate!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

    public function createPenilaian($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('penilaian.create', compact('kelas'));
    }

    /**
     * SIMPAN NILAI & FOTO (Anti-Error & Sesuai Modul)
     */
    public function storePenilaian(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'skor_lantai' => 'required|numeric|min:0|max:1',
            'skor_meja' => 'required|numeric|min:0|max:1',
            'skor_jendela' => 'required|numeric|min:0|max:1',
            'skor_papan' => 'required|numeric|min:0|max:1',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 1. Hitung total skor (0 sampai 4)
        $totalSkor = $request->skor_lantai + $request->skor_meja + $request->skor_jendela + $request->skor_papan;

        // 2. Handle Upload Foto ke Storage Public
        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            // Disimpan di: storage/app/public/penilaian
            $file->storeAs('penilaian', $namaFoto, 'public');
        }

        // 3. Simpan ke Database
        Penilaian::create([
            'kelas_id'    => $request->kelas_id,
            'siswa_id'    => auth()->id() ?? 1, 
            'skor_lantai' => $request->skor_lantai,
            'skor_meja'   => $request->skor_meja,
            'skor_jendela'=> $request->skor_jendela,
            'skor_papan'  => $request->skor_papan,
            'skor'        => $totalSkor,
            'tanggal'     => now(), 
            'foto'        => $namaFoto ? 'penilaian/' . $namaFoto : null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Nilai dan Foto berhasil masuk!');
    }
}