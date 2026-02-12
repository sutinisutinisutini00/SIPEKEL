@php
// Menentukan warna skor (Hijau untuk Bersih, Merah untuk Kotor)
$warnaLantai = $p->skor_lantai == 1 ? 'color: #008000;' : 'color: #FF0000;';
$warnaMeja = $p->skor_meja == 1 ? 'color: #008000;' : 'color: #FF0000;';
$warnaJendela = $p->skor_jendela == 1 ? 'color: #008000;' : 'color: #FF0000;';
$warnaPapan = $p->skor_papan == 1 ? 'color: #008000;' : 'color: #FF0000;';
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <table>
        {{-- HEADER LAPORAN --}}
        <tr>
            <th colspan="3" style="font-size: 16pt; font-weight: bold; text-align: center;">LAPORAN KEBERSIHAN KELAS</th>
        </tr>
        <tr>
            <th colspan="3" style="text-align: center;">Dicetak pada: {{ date('d/m/Y H:i') }} WIB</th>
        </tr>
        <tr><td colspan="3"></td></tr> {{-- Baris Kosong --}}

        {{-- INFORMASI KELAS --}}
        <tr>
            <td style="font-weight: bold; background-color: #D3D3D3;">NAMA KELAS</td>
            <td colspan="2" style="font-weight: bold;">: {{ $p->kelas->nama }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background-color: #D3D3D3;">TANGGAL PENILAIAN</td>
            <td colspan="2">: {{ \Carbon\Carbon::parse($p->tanggal)->format('d F Y') }}</td>
        </tr>
        <tr><td colspan="3"></td></tr> {{-- Baris Kosong --}}

        {{-- TABEL STATUS --}}
        <tr>
            <th style="border: 1px solid #000; background-color: #4F81BD; color: #FFFFFF; font-weight: bold;">ASPEK PENILAIAN</th>
            <th style="border: 1px solid #000; background-color: #4F81BD; color: #FFFFFF; font-weight: bold;">SKOR</th>
            <th style="border: 1px solid #000; background-color: #4F81BD; color: #FFFFFF; font-weight: bold;">STATUS</th>
        </tr>
        <tr>
            <td style="border: 1px solid #000;">Kebersihan Lantai</td>
            <td style="border: 1px solid #000; text-align: center;">{{ $p->skor_lantai }}</td>
            <td style="border: 1px solid #000; font-weight: bold; {{ $warnaLantai }}">{{ $p->skor_lantai == 1 ? 'BERSIH' : 'KOTOR' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000;">Kebersihan Meja & Kursi</td>
            <td style="border: 1px solid #000; text-align: center;">{{ $p->skor_meja }}</td>
            <td style="border: 1px solid #000; font-weight: bold; {{ $warnaMeja }}">{{ $p->skor_meja == 1 ? 'BERSIH' : 'KOTOR' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000;">Kebersihan Jendela</td>
            <td style="border: 1px solid #000; text-align: center;">{{ $p->skor_jendela }}</td>
            <td style="border: 1px solid #000; font-weight: bold; {{ $warnaJendela }}">{{ $p->skor_jendela == 1 ? 'BERSIH' : 'KOTOR' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000;">Kebersihan Papan Tulis</td>
            <td style="border: 1px solid #000; text-align: center;">{{ $p->skor_papan }}</td>
            <td style="border: 1px solid #000; font-weight: bold; {{ $warnaPapan }}">{{ $p->skor_papan == 1 ? 'BERSIH' : 'KOTOR' }}</td>
        </tr>

        {{-- TOTAL SKOR --}}
        <tr>
            <td style="border: 1px solid #000; font-weight: bold; background-color: #FFFF00; text-align: right;">TOTAL SKOR</td>
            <td style="border: 1px solid #000; font-weight: bold; background-color: #FFFF00; text-align: center;">
                {{ $p->skor_lantai + $p->skor_meja + $p->skor_jendela + $p->skor_papan }}
            </td>
            <td style="border: 1px solid #000; background-color: #FFFF00;">/ 4</td>
        </tr>

        <tr><td colspan="3"></td></tr>
        <tr>
            <td colspan="3" style="font-style: italic; font-size: 9pt;">* Laporan ini dihasilkan secara otomatis oleh Sistem Kebersihan Kelas.</td>
        </tr>
    </table>
</body>
</html>