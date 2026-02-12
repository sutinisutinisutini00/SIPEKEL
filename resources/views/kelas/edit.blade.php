@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-20 px-6">
    <div class="bg-white border-4 border-black p-8 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)]">

        {{-- Judul dengan Gaya Brutalist --}}
        <h1 class="text-4xl font-black uppercase italic mb-1 leading-none">
            EDIT <span class="text-blue-600">KELAS.</span>
        </h1>

        <p class="text-gray-400 italic font-bold mb-8 text-xs uppercase tracking-widest">
            Ubah nama kelas: <span class="text-black">{{ $kelas->nama }}</span>
        </p>

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-4 border-red-600 font-bold text-red-600 shadow-[4px_4px_0px_0px_rgba(220,38,38,1)]">
                <p class="uppercase text-xs mb-2 italic">Ada kesalahan input:</p>
                <ul class="list-disc ml-5 text-[10px] uppercase">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Update --}}
        <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
            @csrf
            @method('PATCH') {{-- Gunakan PATCH agar sesuai dengan standar update Laravel --}}

            <div class="mb-8">
                <label class="block font-black uppercase text-xs mb-3">
                    Nama Kelas Baru
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $kelas->nama) }}"
                    class="w-full border-4 border-black px-4 py-4 font-black text-xl focus:bg-yellow-300 outline-none transition-all shadow-[4px_4px_0px_#000]"
                    placeholder="CONTOH: 10 RPL 2"
                    required
                    autofocus
                >
            </div>

            <div class="flex flex-col md:flex-row gap-4">
                <button type="submit"
                    class="flex-1 bg-blue-600 text-white py-4 font-black uppercase italic border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                    💾 Simpan Perubahan
                </button>

                <a href="{{ route('dashboard') }}"
                    class="flex-1 bg-gray-100 text-center py-4 font-black uppercase italic border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all no-underline text-black">
                    ↩ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection