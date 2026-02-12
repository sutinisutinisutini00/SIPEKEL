<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   public function up(): void {
    // 1. Buat Kelas Dulu
    Schema::create('kelas', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->timestamps();
    });

    // 2. Baru Buat Siswa (Karena butuh ID Kelas)
    Schema::create('siswas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_siswa');
        $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
        $table->timestamps();
    });

    // 3. Terakhir Buat Penilaian (Karena butuh ID Siswa)
    Schema::create('penilaians', function (Blueprint $table) {
    $table->id();
    $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade'); // Hubungkan ke Kelas
    $table->integer('skor'); // Skor 1-4
    $table->date('tanggal');
    $table->timestamps();
});
}
    public function down(): void {
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('kelas');
    }
};