@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 mt-10">

    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-4">
            
            {{-- LOGIKA PINTAR TOMBOL KEMBALI --}}
            @if(request('kelas_id'))
                {{-- Jika sedang melihat siswa per kelas, balik ke Data Kelas --}}
                <a href="{{ route('kelas.index') }}" class="bg-gray-200 text-gray-700 px-4 py-3 rounded-xl font-black uppercase text-xs border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                    ⬅ Kembali ke Kelas
                </a>
            @else
                {{-- Jika melihat semua data siswa, balik ke Dashboard --}}
                <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-3 rounded-xl font-black uppercase text-xs border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                    ⬅ Dashboard
                </a>
            @endif
            
            <div>
                <h1 class="text-4xl font-black text-black uppercase tracking-tighter">
                    Data <span class="text-blue-600">Siswa</span>
                </h1>
            </div>
        </div>
        
        <a href="{{ route('siswa.create') }}" class="bg-black text-white px-6 py-3 rounded-xl font-black uppercase text-xs shadow-[4px_4px_0px_0px_rgba(59,130,246,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
            + Tambah Siswa
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 border-2 border-green-500 text-green-700 rounded-xl shadow-[4px_4px_0px_0px_rgba(34,197,94,1)] font-bold text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white border-2 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] rounded-2xl overflow-hidden">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-black">
                    <th class="px-4 py-4 text-left text-black font-black uppercase text-xs w-16 text-center">No</th>
                    <th class="px-4 py-4 text-left text-black font-black uppercase text-xs">Nama</th>
                    <th class="px-4 py-4 text-left text-black font-black uppercase text-xs">Kelas</th>
                    <th class="px-4 py-4 text-center text-black font-black uppercase text-xs">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $item)
                    <tr class="text-black border-b border-gray-200 hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-4 text-center font-bold text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-4 py-4 font-black uppercase tracking-tight">
                            {{ $item->nama ?? $item->nama_siswa ?? $item->NAMA }}
                        </td>
                        <td class="px-4 py-4">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-blue-200">
                                {{ $item->kelas->nama ?? 'Tanpa Kelas' }}
                            </span>
                        </td>
                        
                        <td class="px-4 py-4 text-center">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('siswa.edit', $item->id) }}" 
                                   class="px-3 py-1 bg-yellow-400 border-2 border-black text-black font-black rounded-lg text-[10px] uppercase shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                                    Edit
                                </a>
                                
                                <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 bg-red-500 border-2 border-black text-white font-black rounded-lg text-[10px] uppercase shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-10 text-gray-500 font-black uppercase italic tracking-widest">
                            Belum ada data siswa
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection