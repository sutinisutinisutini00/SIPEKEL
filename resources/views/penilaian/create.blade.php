@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center items-center px-6 pb-20">
    
    <div class="mb-10 text-center">
        <h1 class="text-5xl font-black text-black uppercase tracking-tighter italic">INPUT <span class="text-blue-600">NILAI.</span></h1>
        <p class="font-bold text-gray-400 uppercase text-xs tracking-widest mt-2 italic">🏫 Kelas: {{ $kelas->nama }}</p>
    </div>

    <div class="w-full max-w-xl">
        <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border-4 border-black shadow-[15px_15px_0px_0px_rgba(0,0,0,1)] p-10 rounded-[40px]">
            @csrf
            
            <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

            <div class="space-y-6 mb-10">
                @foreach(['lantai', 'meja', 'jendela', 'papan'] as $item)
                <div class="flex items-center justify-between p-4 border-2 border-black rounded-xl hover:bg-blue-50 transition-colors">
                    <label class="font-black uppercase text-sm">Kebersihan {{ $item }}</label>
                    <select name="skor_{{ $item }}" class="border-2 border-black rounded-lg p-2 font-bold focus:ring-2 focus:ring-blue-600 outline-none" required>
                        <option value="1">✔ Bersih (1)</option>
                        <option value="0">✘ Kotor (0)</option>
                    </select>
                </div>
                @endforeach

                {{-- Bagian Foto dengan Preview --}}
                <div class="p-4 border-2 border-black rounded-xl bg-gray-50">
                    <label class="block font-black uppercase text-sm mb-2 italic">📸 Upload Bukti Foto</label>
                    
                    {{-- Preview Area --}}
                    <div id="preview-container" class="hidden mb-4 border-4 border-black rounded-lg overflow-hidden shadow-[4px_4px_0px_#000]">
                        <img id="image-preview" src="#" class="w-full h-48 object-cover">
                    </div>

                    <input type="file" name="foto" id="foto-input" accept="image/*" 
                           class="w-full font-bold cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-2 file:border-black file:text-xs file:font-black file:bg-yellow-400 file:text-black hover:file:bg-yellow-500" 
                           required>
                    <p class="text-[9px] font-black text-gray-400 mt-2 uppercase italic">*Maksimal file 2MB (JPG/PNG)</p>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <button type="submit" class="w-full bg-blue-600 text-white font-black uppercase py-5 rounded-2xl border-4 border-black shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
                    🚀 Simpan Penilaian
                </button>
                <a href="{{ route('kelas.index') }}" class="w-full bg-white text-black text-center font-black uppercase py-5 rounded-2xl border-4 border-black shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all no-underline">
                    ✖ Batal
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Script untuk Preview Foto Otomatis --}}
<script>
    document.getElementById('foto-input').onchange = evt => {
        const [file] = document.getElementById('foto-input').files
        if (file) {
            const container = document.getElementById('preview-container');
            const preview = document.getElementById('image-preview');
            preview.src = URL.createObjectURL(file);
            container.classList.remove('hidden');
        }
    }
</script>
@endsection