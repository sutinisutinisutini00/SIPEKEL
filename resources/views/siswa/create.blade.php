@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center items-center px-6 pb-20">
    
    <div class="mb-10 text-center">
        <h1 class="text-5xl font-black text-black uppercase tracking-tighter italic">TAMBAH <span class="text-blue-600">SISWA.</span></h1>
        <p class="font-bold text-gray-400 uppercase text-xs tracking-widest mt-2">Pastikan data kelas sudah terdaftar sebelum menambah siswa</p>
    </div>

    <div class="w-full max-w-xl">
        <form action="{{ route('siswa.store') }}" method="POST" class="bg-white border-4 border-black shadow-[15px_15px_0px_0px_rgba(0,0,0,1)] p-10 rounded-[40px]">
            @csrf

            <div class="mb-8">
                <label class="block font-black uppercase text-sm tracking-widest mb-3 text-center md:text-left">Nama Lengkap Siswa</label>
                <input type="text" name="nama_siswa" placeholder="Ketik nama siswa..." required
                    class="w-full border-4 border-black p-5 rounded-2xl font-bold text-lg shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] focus:shadow-none focus:translate-x-1 focus:translate-y-1 transition-all outline-none">
            </div>

            <div class="mb-10">
                <label class="block font-black uppercase text-sm tracking-widest mb-3 text-center md:text-left">Pilih Kelas</label>
                <div class="relative">
                    <select name="kelas_id" required
                        class="w-full border-4 border-black p-5 rounded-2xl font-bold text-lg shadow-[5px_5px_0px_0px_rgba(253,224,71,1)] appearance-none outline-none">
                        <option value="" disabled selected>-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <button type="submit" 
                    class="w-full bg-blue-600 text-white font-black uppercase tracking-widest py-5 rounded-2xl border-4 border-black shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                    Simpan Data Siswa
                </button>
                
                <a href="{{ route('siswa.index') }}" 
                    class="w-full bg-gray-200 text-black text-center font-black uppercase tracking-widest py-5 rounded-2xl border-4 border-black shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection