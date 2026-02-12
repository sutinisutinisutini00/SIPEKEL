@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    {{-- HEADER & NAVIGASI ATAS --}}
    <div class="flex flex-col gap-6 mb-12">
        <a href="{{ route('dashboard') }}" class="w-fit inline-flex items-center gap-2 bg-white border-4 border-black px-4 py-2 font-black uppercase text-[10px] shadow-[4px_4px_0px_#000] hover:translate-x-1 hover:translate-y-1 transition-all no-underline text-black">
            ← Kembali ke Dashboard
        </a>
        
        <div class="flex flex-col md:flex-row justify-between items-end gap-6">
            <h1 class="text-6xl font-black uppercase italic leading-none">DAFTAR <span class="text-blue-600">KELAS.</span></h1>
            
            <div class="flex gap-4 w-full md:w-auto">
                <a href="{{ route('penilaian.index') }}" class="flex-1 md:flex-none bg-yellow-400 text-black border-4 border-black px-6 py-4 font-black uppercase italic text-xs shadow-[6px_6px_0px_#000] hover:translate-y-1 hover:shadow-none transition-all no-underline text-center">
                    📜 Riwayat Penilaian
                </a>

                {{-- HANYA ADMIN YANG BISA TAMBAH KELAS --}}
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('kelas.create') }}" class="flex-1 md:flex-none bg-[#00E0FF] text-black border-4 border-black px-8 py-4 font-black uppercase italic text-xs shadow-[6px_6px_0px_#000] hover:translate-y-1 hover:shadow-none transition-all no-underline text-center">
                        + Tambah Kelas Baru
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- GRID KELAS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($kelases as $k)
            <div class="bg-white border-4 border-black p-8 shadow-[10px_10px_0px_#000] rounded-xl flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-6 border-b-4 border-black pb-4">
                        <h2 class="text-3xl font-black uppercase italic">{{ $k->nama }}</h2>
                    </div>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="flex flex-col gap-3">
                    
                    {{-- 1. TOMBOL INPUT NILAI (HANYA UNTUK PENILAI/ADMIN) --}}
                    {{-- Berdasarkan Bab 1.1: Siswa tidak boleh menginput nilai --}}
                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'penilai')
                        <a href="{{ route('penilaian.create', $k->id) }}" class="w-full text-center bg-green-400 border-2 border-black py-3 text-[10px] font-black uppercase shadow-[3px_3px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all no-underline text-black">
                            📝 Input Nilai Baru
                        </a>
                    @else
                        {{-- Tampilan untuk Siswa: Hanya label atau tombol non-aktif --}}
                        <div class="w-full text-center bg-gray-200 border-2 border-black py-3 text-[10px] font-black uppercase text-gray-500 italic">
                            Akses Penilaian Terbatas
                        </div>
                    @endif

                    {{-- 2. AKSI KHUSUS ADMIN (EDIT & HAPUS) --}}
                    @if(Auth::user()->role == 'admin')
                        <div class="flex gap-3">
                            <a href="{{ route('kelas.edit', $k->id) }}" class="flex-1 text-center bg-blue-400 border-2 border-black py-3 text-[10px] font-black uppercase shadow-[3px_3px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all no-underline text-black">
                                ✏️ Edit
                            </a>
                            
                            <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus kelas {{ $k->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-500 text-white border-2 border-black py-3 text-[10px] font-black uppercase shadow-[3px_3px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full border-4 border-dashed border-black p-20 text-center">
                <p class="font-black text-gray-400 uppercase italic">Belum ada data kelas.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection