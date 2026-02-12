<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan daftar siswa
   public function index(Request $request)
{
    // 1. Tangkap ID kelas dari link yang diklik tadi
    $kelasId = $request->get('kelas_id');

    // 2. Ambil data siswa. 
    // Jika ada kelas_id, saring (filter). Jika tidak ada, tampilkan semua.
    $siswas = \App\Models\Siswa::with('kelas')
        ->when($kelasId, function ($query) use ($kelasId) {
            return $query->where('kelas_id', $kelasId);
        })
        ->get();

    // 3. Kirim ke tampilan (view) siswa
    return view('siswa.index', compact('siswas'));
}

    // Menampilkan form tambah siswa
    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();
        return view('siswa.create', compact('kelas'));
    }

    // Menyimpan siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        Siswa::create($request->only('nama_siswa', 'kelas_id'));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // Menampilkan form edit siswa
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::orderBy('nama')->get();
        
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    // Memperbarui data siswa
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'kelas_id'   => 'required|exists:kelas,id',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($validated);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * INI FUNGSI YANG TADI HILANG (PENGHAPUS DATA)
     * Menghilangkan error "Method destroy does not exist"
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}