public function run(): void
{
    $data = [
        ['aspek' => 'Kebersihan', 'nama_kriteria' => 'Lantai kelas bersih'],
        ['aspek' => 'Kebersihan', 'nama_kriteria' => 'Meja dan kursi bersih'],
        ['aspek' => 'Kebersihan', 'nama_kriteria' => 'Papan tulis bersih'],
        ['aspek' => 'Kebersihan', 'nama_kriteria' => 'Tempat sampah tersedia dan digunakan'],
        ['aspek' => 'Keindahan', 'nama_kriteria' => 'Penataan meja dan kursi rapi'],
        ['aspek' => 'Keindahan', 'nama_kriteria' => 'Hiasan kelas edukatif'],
        ['aspek' => 'Keindahan', 'nama_kriteria' => 'Dinding bersih dan rapi'],
        ['aspek' => 'Ketertiban', 'nama_kriteria' => 'Jadwal piket terpampang dan dilaksanakan'],
        ['aspek' => 'Ketertiban', 'nama_kriteria' => 'Struktur organisasi kelas terpampang'],
        ['aspek' => 'Ketertiban', 'nama_kriteria' => 'Perlengkapan kelas tertata'],
        ['aspek' => 'Keamanan', 'nama_kriteria' => 'Instalasi listrik aman'],
        ['aspek' => 'Keamanan', 'nama_kriteria' => 'Meja dan kursi tidak membahayakan'],
        ['aspek' => 'Keamanan', 'nama_kriteria' => 'Jalur keluar kelas tidak terhalang'],
        ['aspek' => 'Kekeluargaan', 'nama_kriteria' => 'Kerja sama antar siswa'],
        ['aspek' => 'Kekeluargaan', 'nama_kriteria' => 'Suasana kelas nyaman dan saling menghargai'],
    ];

    foreach ($data as $item) {
        \App\Models\Kriteria::create($item);
    }
}