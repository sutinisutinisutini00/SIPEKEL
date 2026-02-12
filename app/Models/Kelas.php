<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['nama'];

    // Relasi ke banyak penilaian
    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }

    // Relasi khusus untuk mengambil satu penilaian terbaru (Ini yang kurang!)
    public function penilaianTerakhir()
    {
        return $this->hasOne(Penilaian::class)->latestOfMany();
    }
}