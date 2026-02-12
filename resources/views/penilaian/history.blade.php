{{-- Rincian Skor --}}
<div class="space-y-1 mb-4">
    <div class="flex justify-between items-center text-[10px] font-black uppercase italic">
        <span class="text-gray-400">LANTAI</span>
        <span class="{{ $h->skor_lantai > 0 ? 'text-green-500' : 'text-red-500' }}">
            {{ $h->skor_lantai > 0 ? '✔ BERSIH' : '✘ KOTOR' }}
        </span>
    </div>
    <div class="flex justify-between items-center text-[10px] font-black uppercase italic">
        <span class="text-gray-400">MEJA</span>
        <span class="{{ $h->skor_meja > 0 ? 'text-green-500' : 'text-red-500' }}">
            {{ $h->skor_meja > 0 ? '✔ BERSIH' : '✘ KOTOR' }}
        </span>
    </div>
</div>

{{-- BAGIAN TOMBOL FOTO (SEMPURNA) --}}
<div class="mt-4 pt-4 border-t-4 border-black border-dashed">
    @if($h->foto)
        <button onclick="bukaModal('{{ $h->foto_url }}')" 
                class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-black uppercase py-3 rounded-xl border-4 border-black shadow-[4px_4px_0px_#000] active:translate-x-1 active:translate-y-1 active:shadow-none transition-all flex items-center justify-center gap-2 text-[10px] tracking-widest">
            📸 LIHAT FOTO BUKTI
        </button>
    @else
        <div class="bg-gray-100 border-4 border-black border-dotted p-3 text-center rounded-xl">
            <p class="text-[8px] font-black uppercase text-gray-400 italic">Foto Tidak Tersedia</p>
        </div>
    @endif
</div>

{{-- MODAL POP-UP (Letakkan ini di bagian paling bawah file Blade, sebelum @endsection) --}}
<div id="modalFoto" class="fixed inset-0 z-[999] hidden flex items-center justify-center p-4">
    {{-- Overlay Gelap --}}
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="tutupModal()"></div>
    
    {{-- Konten Box --}}
    <div class="relative bg-white border-4 border-black p-4 rounded-[30px] shadow-[20px_20px_0px_0px_rgba(0,0,0,1)] max-w-lg w-full transform scale-95 transition-transform">
        <div class="flex justify-between items-center mb-4 px-2">
            <h3 class="font-black uppercase italic text-xs">📸 Bukti Foto Kebersihan</h3>
            <button onclick="tutupModal()" class="text-red-600 font-black hover:scale-110 transition-transform">✖</button>
        </div>

        <div class="border-4 border-black rounded-2xl overflow-hidden bg-gray-200 shadow-[8px_8px_0px_#000]">
            <img id="fotoBesar" src="" class="w-full h-auto max-h-[60vh] object-contain">
        </div>
        
        <button onclick="tutupModal()" 
                class="mt-6 w-full bg-blue-600 text-white font-black py-4 rounded-2xl border-4 border-black shadow-[5px_5px_0px_#000] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all uppercase tracking-widest text-xs">
            ⬅ Kembali ke Riwayat
        </button>
    </div>
</div>

{{-- SCRIPT INTERAKTIF --}}
<script>
    function bukaModal(url) {
        const modal = document.getElementById('modalFoto');
        const img = document.getElementById('fotoBesar');
        img.src = url;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Kunci scroll layar utama
    }

    function tutupModal() {
        const modal = document.getElementById('modalFoto');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Aktifkan scroll lagi
    }
</script>