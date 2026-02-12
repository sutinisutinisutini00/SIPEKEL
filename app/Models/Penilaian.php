<?php

namespace App\Models; // PERBAIKAN: Alamat harus ke folder Models

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    // Pastikan nama tabel di database adalah 'penilaians' (pakai s)
    protected $table = 'penilaians';

    protected $fillable = [
        'kelas_id', 
        'siswa_id',    
        'skor_lantai', 
        'skor_meja', 
        'skor_jendela', 
        'skor_papan', 
        'skor',        
        'tanggal',     
        'foto'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * ACCESSOR FOTO: Di Blade cukup panggil {{ $p->foto_url }}
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        
        return "https://placehold.co/600x400?text=Tidak+Ada+Foto"; 
    }

    /**
     * Relasi ke Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke User/Siswa (Penginput)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}