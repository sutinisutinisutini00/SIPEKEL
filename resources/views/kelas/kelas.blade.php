@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-black uppercase">
            Daftar <span class="text-blue-600">Kelas</span>
        </h1>

        <a href="{{ route('kelas.create') }}"
           class="bg-black text-white px-4 py-2 text-xs font-black uppercase rounded shadow">
            + Tambah Kelas
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @forelse($kelases as $k)

        <div class="bg-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] rounded-xl">

            <h2 class="text-xl font-black uppercase">
                {{ $k->nama }}
            </h2>

            <p class="text-gray-500 font-bold mt-2">
                {{ $k->siswas_count }} Siswa Terdaftar
            </p>

            <div class="mt-4 space-y-3">

                {{-- LIHAT SISWA PER KELAS --}}
                <a href="{{ route('siswa.index',['kelas_id'=>$k->id]) }}"
                   class="block text-xs font-black underline">
                    Lihat Siswa →
                </a>

                {{-- PENILAIAN --}}
                <a href="{{ route('penilaian.create',$k->id) }}"
                   class="block text-center bg-yellow-400 border-2 border-black py-2 text-[10px] font-black uppercase">
                    ⭐ Nilai Kebersihan
                </a>

            </div>

        </div>

        @empty

        <div class="col-span-3 text-center border-4 border-black p-10">
            Belum ada data kelas.
        </div>

        @endforelse

    </div>

</div>
@endsection
