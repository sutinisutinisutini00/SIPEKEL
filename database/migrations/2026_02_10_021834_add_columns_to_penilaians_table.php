<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            // 1. Tambahkan kolom siswa_id jika belum ada
            if (!Schema::hasColumn('penilaians', 'siswa_id')) {
                $table->foreignId('siswa_id')->after('kelas_id')->nullable()->constrained('users');
            }

            // 2. Tambahkan kolom foto jika belum ada
            if (!Schema::hasColumn('penilaians', 'foto')) {
                $table->string('foto')->after('skor_papan')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn(['siswa_id', 'foto']);
        });
    }
};