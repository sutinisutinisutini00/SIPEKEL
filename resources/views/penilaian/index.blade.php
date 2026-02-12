@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 px-6 pb-20">
    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-5xl font-black text-black uppercase tracking-tighter italic">
            RIWAYAT <span class="text-blue-600">PENILAIAN.</span>
        </h1>
        <a href="{{ url('/') }}" class="bg-yellow-400 text-black text-[10px] font-black uppercase px-6 py-2 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
            ⬅️ Dashboard
        </a>
    </div>

    {{-- CEK DATA --}}
    @if(isset($penilaians) && $penilaians->isEmpty())
        <div class="border-4 border-black p-10 rounded-[30px] text-center bg-gray-100">
            <p class="font-black text-2xl uppercase">Belum ada data penilaian.</p>
        </div>
    @elseif(isset($penilaians))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($penilaians as $p)
                <div class="bg-white border-4 border-black shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] p-6 rounded-[30px]">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <span class="bg-blue-600 text-white text-xs font-black px-3 py-1 rounded-full uppercase">
                                {{ $p->kelas->nama }}
                            </span>
                            <p class="text-gray-400 text-xs font-bold mt-2 uppercase">{{ $p->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase text-gray-400">Total Skor</p>
                            <p class="text-3xl font-black text-blue-600">
                                {{ $p->skor_lantai + $p->skor_meja + $p->skor_jendela + $p->skor_papan }}
                            </p>
                        </div>
                    </div>

                    @if($p->foto)
                        <button onclick="bukaFoto('{{ asset('storage/' . $p->foto) }}', '{{ $p->id }}')" 
                                class="w-full bg-blue-600 text-white font-black uppercase py-3 rounded-xl border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all flex items-center justify-center gap-2 text-xs">
                            📸 LIHAT FOTO BUKTI
                        </button>
                    @else
                        <div class="bg-gray-100 border-2 border-dashed border-gray-300 p-3 text-center rounded-xl">
                            <p class="text-[10px] font-bold text-gray-400 uppercase italic">Foto tidak tersedia</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        {{-- Pesan darurat jika variabel lupa dikirim dari Controller --}}
        <div class="border-4 border-black p-10 rounded-[30px] text-center bg-red-100">
            <p class="font-black text-xl uppercase text-red-600">Gagal memuat data! (Controller tidak mengirim data)</p>
        </div>
    @endif
</div>

{{-- MODAL POP-UP --}}
<div id="modalFoto" class="fixed inset-0 z-[999] hidden flex items-center justify-center p-6">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="tutupFoto()"></div>
    <div class="relative bg-white border-4 border-black p-4 rounded-[30px] shadow-[20px_20px_0px_0px_rgba(0,0,0,1)] max-w-lg w-full">
        <div class="mb-4 flex justify-between items-center">
            <h3 class="font-black uppercase italic text-sm">📸 BUKTI FOTO</h3>
            <button onclick="tutupFoto()" class="text-red-600 font-black text-xl hover:rotate-90 transition-all">✖</button>
        </div>
        <div class="border-4 border-black rounded-xl overflow-hidden shadow-[8px_8px_0px_#000]">
            <img id="imgBesar" src="" class="w-full h-auto max-h-[60vh] object-contain bg-gray-100">
        </div>
        <div class="mt-6 grid grid-cols-3 gap-2">
            <a id="linkPdf" href="#" class="bg-red-600 text-white text-[10px] font-black uppercase py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center justify-center">📄 PDF</a>
            <a id="linkExcel" href="#" class="bg-green-600 text-white text-[10px] font-black uppercase py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center justify-center">📊 EXCEL</a>
            <button onclick="tutupFoto()" class="bg-yellow-400 text-black text-[10px] font-black uppercase py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">⬅️ KEMBALI</button>
        </div>
    </div>
</div>

<script>
    function bukaFoto(url, id) {
        document.getElementById('imgBesar').src = url;
        
        // Memasukkan ID ke dalam link download agar tidak error 404
        document.getElementById('linkPdf').href = "{{ url('/penilaian/export') }}/" + id;
        document.getElementById('linkExcel').href = "{{ url('/penilaian/export-excel') }}/" + id;
        
        document.getElementById('modalFoto').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function tutupFoto() {
        document.getElementById('modalFoto').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endsection