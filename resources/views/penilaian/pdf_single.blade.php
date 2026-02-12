<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        .table { width: 100%; border-collapse: collapse; }
        .table td, .table th { border: 1px solid #000; padding: 10px; }
        .foto { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <h2>LAPORAN KEBERSIHAN: {{ $p->kelas->nama }}</h2>
    <table class="table">
        <tr><td>Tanggal</td><td>{{ $p->tanggal->format('d/m/Y') }}</td></tr>
        <tr><td>Status Lantai</td><td>{{ $p->skor_lantai ? 'BERSIH' : 'KOTOR' }}</td></tr>
        <tr><td>Status Meja</td><td>{{ $p->skor_meja ? 'BERSIH' : 'KOTOR' }}</td></tr>
    </table>
    <div class="foto">
        <p><strong>FOTO BUKTI:</strong></p>
        @if(isset($imageData))
            <img src="{{ $imageData }}" width="300">
        @else
            <p>Tidak ada foto</p>
        @endif
    </div>
</body>
</html>