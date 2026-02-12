<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Ambil data kelas beserta penilaian terakhirnya
            $dataKelas = Kelas::with('penilaianTerakhir')->orderBy('nama', 'asc')->get();
        } catch (\Exception $e) {
            $dataKelas = collect();
        }

        $totalKelas   = $dataKelas->count();
        $kelasDinilai = $dataKelas->filter(fn($k) => $k->penilaianTerakhir !== null)->count();
        $persentase   = $totalKelas > 0 ? round(($kelasDinilai / $totalKelas) * 100) : 0;

        return view('dashboard', compact('dataKelas', 'totalKelas', 'kelasDinilai', 'persentase'));
    }
}