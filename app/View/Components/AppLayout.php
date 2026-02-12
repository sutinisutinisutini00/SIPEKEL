<x-app-layout>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;700&display=swap" rel="stylesheet">

<style>
    /* Container Utama */
    .neo-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 50px 20px;
    }

    /* Kartu Utama Neubrutalism */
    .neo-card {
        background: white;
        border: 4px solid #000;
        box-shadow: 12px 12px 0px #000; /* Shadow lebih tebal agar tegas */
        border-radius: 24px;
        width: 100%;
        max-width: 550px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    /* Header Hitam Pekat */
    .neo-header {
        background: #000;
        color: #fff;
        padding: 22px;
        font-weight: 800;
        text-transform: uppercase;
        text-align: center;
        letter-spacing: 1px;
        font-size: 1.1rem;
    }

    .neo-body {
        padding: 30px;
    }

    /* Grid 2 Kolom (Dempet) */
    .grid-inputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    /* Label Font Kecil & Tebal */
    .neo-label {
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.7rem;
        margin-bottom: 8px;
        color: #000;
        display: flex;
        align-items: center;
    }

    .neo-label::after {
        content: " *";
        color: #ef4444;
        margin-left: 4px;
    }

    /* Select Box Custom */
    .neo-select {
        padding: 14px;
        border: 3px solid #000;
        border-radius: 14px;
        font-weight: 700;
        background: #fff;
        cursor: pointer;
        width: 100%;
        transition: transform 0.1s;
        font-size: 0.9rem;
    }

    .neo-select:focus {
        outline: none;
        background: #f0f9ff;
    }

    /* Tombol-Tombol */
    .btn-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 15px;
    }

    .btn-simpan {
        background: #2563eb;
        color: white;
        border: 4px solid #000;
        padding: 16px;
        border-radius: 16px;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 5px 5px 0px #000;
        cursor: pointer;
        transition: 0.1s;
        font-size: 0.9rem;
    }

    .btn-batal {
        background: #fff;
        color: #000;
        border: 4px solid #000;
        padding: 16px;
        border-radius: 16px;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 5px 5px 0px #000;
        text-decoration: none;
        text-align: center;
        transition: 0.1s;
        font-size: 0.9rem;
    }

    /* Efek Klik (Mendalam) */
    .btn-simpan:active, .btn-batal:active, .neo-select:active {
        box-shadow: 0px 0px 0px #000;
        transform: translate(5px, 5px);
    }

    /* Responsive untuk Layar HP */
    @media (max-width: 480px) {
        .grid-inputs { grid-template-columns: 1fr; gap: 15px; }
        .btn-container { grid-template-columns: 1fr; }
        .neo-card { box-shadow: 8px 8px 0px #000; }
    }
</style>

<div class="neo-wrapper">
    <div class="neo-card">
        <div class="neo-header">
            FORM PENILAIAN: {{ $kelas->nama_kelas }}
        </div>

        <div class="neo-body">
            <form action="{{ route('penilaian.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                <div class="grid-inputs">
                    <div class="form-group">
                        <label class="neo-label">Kondisi Lantai</label>
                        <select name="skor_lantai" class="neo-select">
                            <option value="1">✨ BERSIH</option>
                            <option value="0">❌ KOTOR</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="neo-label">Kondisi Meja</label>
                        <select name="skor_meja" class="neo-select">
                            <option value="1">✨ RAPI</option>
                            <option value="0">❌ BERANTAKAN</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="neo-label">Kondisi Jendela</label>
                        <select name="skor_jendela" class="neo-select">
                            <option value="1">✨ BERSIH</option>
                            <option value="0">❌ BERDEBU</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="neo-label">Papan Tulis</label>
                        <select name="skor_papan" class="neo-select">
                            <option value="1">✨ BERSIH</option>
                            <option value="0">❌ KOTOR</option>
                        </select>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn-simpan">SIMPAN DATA</button>
                    <a href="{{ route('dashboard') }}" class="btn-batal">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</div>
</x-app-layout>