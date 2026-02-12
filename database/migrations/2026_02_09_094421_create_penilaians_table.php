<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('kelas_id')->constrained()->onDelete('cascade'); // Foreign key ke kelas
            $table->foreignId('siswa_id')->constrained()->onDelete('cascade'); // Foreign key ke siswa
            $table->tinyInteger('skor_lantai')->default(0);
            $table->tinyInteger('skor_meja')->default(0);
            $table->tinyInteger('skor_jendela')->default(0);
            $table->tinyInteger('skor_papan')->default(0);
            $table->date('tanggal');
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
