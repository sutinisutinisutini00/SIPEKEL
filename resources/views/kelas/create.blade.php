@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10 px-4">
    <div class="bg-white rounded-2xl shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] border-4 border-black overflow-hidden">

        <div class="bg-black px-6 py-4 border-b-4 border-black">
            <h3 class="text-lg font-black text-white uppercase tracking-widest">
                Tambah Data Kelas
            </h3>
        </div>

        <div class="p-8">
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf

                <div class="mb-8">
                    <label for="nama" class="block mb-2 text-sm font-black uppercase">
                        Nama Kelas <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           id="nama"
                           value="{{ old('nama') }}"
                           placeholder="Contoh: Kelas 5A"
                           class="w-full px-4 py-3 rounded-xl border-4 border-black focus:ring-0 focus:bg-blue-50 outline-none @error('nama') border-red-500 @enderror"
                           required>

                    @error('nama')
                        <p class="mt-2 text-sm text-red-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit"
                            class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-all active:translate-y-1 active:shadow-none uppercase tracking-widest">
                        Simpan Kelas
                    </button>

                    <a href="{{ route('kelas.index') }}"
                       class="px-6 py-4 bg-gray-200 hover:bg-gray-300 text-black font-black rounded-xl border-4 border-black uppercase tracking-widest transition-all">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection