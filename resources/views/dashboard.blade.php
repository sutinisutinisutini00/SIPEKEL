@extends('layouts.app')

@section('content')
{{-- NAVIGASI DENGAN DROPDOWN --}}
<nav class="bg-white border-b-4 border-black px-6 py-4 mb-10 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-8">
            <a href="{{ route('dashboard') }}" class="text-2xl font-black uppercase italic text-black no-underline">
                E-SISWA<span class="text-blue-600">.</span>
            </a>
            <div class="flex gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold uppercase text-xs border-b-2 border-black">Dashboard</a>
                <a href="{{ route('kelas.index') }}" class="font-bold uppercase text-xs text-gray-400 hover:text-black">Data Kelas</a>
            </div>
        </div>
        
        <div class="flex items-center gap-6">
            <div class="relative group">
                <button class="flex items-center gap-2 font-black text-sm italic hover:text-blue-600 transition-all cursor-pointer bg-gray-50 px-3 py-2 border-2 border-black shadow-[3px_3px_0px_#000] group-hover:shadow-none group-hover:translate-x-0.5 group-hover:translate-y-0.5">
                    {{ Auth::user()->name ?? 'User' }} 
                    <span class="text-blue-600">({{ strtoupper(Auth::user()->role ?? 'siswa') }})</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div class="absolute right-0 mt-1 w-56 bg-white border-4 border-black shadow-[6px_6px_0px_#000] hidden group-hover:block z-[100]">
                    <div class="p-2 text-[8px] font-black uppercase border-b-2 border-black bg-yellow-400 text-center text-black">Pindah Akun Cepat</div>
                    @foreach(\App\Models\User::all() as $u)
                        <a href="{{ route('dev.login', $u->id) }}" class="block px-4 py-3 text-[10px] font-black uppercase hover:bg-black hover:text-white transition-all border-b-2 border-black last:border-0 no-underline text-black">
                           <div class="flex justify-between items-center">
                               <span>{{ $u->name }}</span>
                               <span class="text-[7px] bg-blue-100 text-blue-800 px-1 border border-blue-800">{{ strtoupper($u->role) }}</span>
                           </div>
                        </a>
                    @endforeach
                    <div class="border-t-4 border-black bg-red-50">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-[10px] font-black uppercase text-red-600 hover:bg-red-600 hover:text-white transition-all italic">
                                ↪ Logout Aplikasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-6 pb-20">
    <div class="mb-10 text-center md:text-left">
        <h1 class="text-6xl font-black uppercase italic leading-none">DASHBOARD <span class="text-blue-600">KEBERSIHAN.</span></h1>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-[#FF5C00] border-4 border-black p-8 rounded-[40px] shadow-[10px_10px_0px_#000]">
            <h3 class="font-black text-xs italic mb-2 uppercase tracking-widest text-black/60">Total Kelas</h3>
            <p class="text-8xl font-black leading-none">{{ $totalKelas ?? 0 }}</p>
        </div>
        <div class="bg-[#00E0FF] border-4 border-black p-8 rounded-[40px] shadow-[10px_10px_0px_#000]">
            <h3 class="font-black text-xs italic mb-2 uppercase tracking-widest text-black/60">Kelas Dinilai</h3>
            <p class="text-8xl font-black leading-none">{{ $kelasDinilai ?? 0 }}</p>
        </div>
    </div>

    {{-- SECTION PODIUM TOP 3 --}}
    <div class="mb-20">
        <h2 class="text-3xl font-black uppercase italic mb-12 underline decoration-blue-600 decoration-8 underline-offset-8 text-center">🏆 Top 3 Kelas Terbersih</h2>
        <div class="flex flex-col md:flex-row items-end justify-center gap-6 min-h-[350px]">
            @php
                $topKelas = collect($dataKelas ?? [])->map(function($k) {
                    $lp = $k->penilaianTerakhir;
                    $k->skor_total = $lp ? (($lp->skor_lantai ?? 0) + ($lp->skor_meja ?? 0) + ($lp->skor_jendela ?? 0) + ($lp->skor_papan ?? 0)) : 0;
                    return $k;
                })->sortByDesc('skor_total')->take(3)->values();
            @endphp

            @if(isset($topKelas[1])) {{-- JUARA 2 --}}
            <div class="flex-1 w-full flex flex-col items-center">
                <div class="mb-3 font-black uppercase italic text-sm">{{ $topKelas[1]->nama }}</div>
                <div class="w-full bg-gray-300 border-4 border-black shadow-[8px_8px_0px_#000] h-32 flex flex-col items-center justify-center relative">
                    <span class="text-6xl font-black opacity-20 absolute top-2">2</span>
                    <p class="font-black text-2xl italic z-10">{{ $topKelas[1]->skor_total }}/4</p>
                </div>
            </div>
            @endif

            @if(isset($topKelas[0])) {{-- JUARA 1 --}}
            <div class="flex-1 w-full flex flex-col items-center order-first md:order-none">
                <div class="mb-3 font-black uppercase italic text-xl text-blue-600">👑 {{ $topKelas[0]->nama }}</div>
                <div class="w-full bg-yellow-400 border-4 border-black shadow-[10px_10px_0px_#000] h-56 flex flex-col items-center justify-center relative">
                    <span class="text-8xl font-black opacity-20 absolute top-2">1</span>
                    <p class="font-black text-4xl italic z-10">{{ $topKelas[0]->skor_total }}/4</p>
                </div>
            </div>
            @endif

            @if(isset($topKelas[2])) {{-- JUARA 3 --}}
            <div class="flex-1 w-full flex flex-col items-center">
                <div class="mb-3 font-black uppercase italic text-sm">{{ $topKelas[2]->nama }}</div>
                <div class="w-full bg-[#FF5C00] border-4 border-black shadow-[6px_6px_0px_#000] h-24 flex flex-col items-center justify-center relative">
                    <span class="text-5xl font-black opacity-20 absolute top-1">3</span>
                    <p class="font-black text-xl italic z-10">{{ $topKelas[2]->skor_total }}/4</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- PAPAN SKOR --}}
    <h2 class="text-3xl font-black uppercase italic mb-8 underline decoration-yellow-400 decoration-8 underline-offset-8">Papan Skor Kelas</h2>
    <div class="space-y-6 mb-20">
        @forelse(($dataKelas ?? []) as $kelas)
            @php
                $lastP = $kelas->penilaianTerakhir;
                $skor = $lastP ? (($lastP->skor_lantai ?? 0) + ($lastP->skor_meja ?? 0) + ($lastP->skor_jendela ?? 0) + ($lastP->skor_papan ?? 0)) : 0;
                $warnaBar = $skor >= 4 ? 'bg-green-500' : ($skor >= 3 ? 'bg-yellow-400' : 'bg-red-500');
                $role = Auth::user()->role ?? 'siswa';
            @endphp
            <div class="flex items-center gap-8 bg-white p-6 border-4 border-black shadow-[8px_8px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                <div class="w-48"><h4 class="font-black text-2xl italic uppercase">{{ $kelas->nama }}</h4></div>
                <div class="flex-1">
                    <div class="border-4 border-black h-10 bg-gray-100 p-1">
                        <div class="{{ $warnaBar }} h-full border-2 border-black transition-all duration-1000" style="width: {{ ($skor / 4) * 100 }}%"></div>
                    </div>
                </div>
                <div class="w-24 text-center">
                    <p class="font-black text-4xl italic">{{ $skor }}<span class="text-sm not-italic text-gray-400">/4</span></p>
                </div>
                <div class="flex gap-2">
                    @if($role == 'admin' || $role == 'osis')
                        <a href="{{ route('penilaian.create', $kelas->id) }}" class="bg-blue-600 text-white px-4 py-3 border-4 border-black font-black uppercase text-[10px] shadow-[3px_3px_0px_#000] hover:bg-black transition-all no-underline">Nilai</a>
                    @else
                        <span class="px-4 py-2 border-2 border-black border-dashed text-[10px] font-black uppercase text-gray-400 italic">Hanya Pantau</span>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center font-black text-gray-400 py-10 italic uppercase border-4 border-dashed border-black">Belum Ada Data Kelas.</p>
        @endforelse
    </div>

    {{-- GRAFIK VISUAL --}}
    <div class="bg-white border-4 border-black p-8 shadow-[10px_10px_0px_#000] rounded-[40px]">
        <h2 class="text-3xl font-black uppercase italic mb-8">Statistik <span class="text-blue-600">Visual.</span></h2>
        <div class="h-[400px]"><canvas id="kebersihanChart"></canvas></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('kebersihanChart');
        if (!ctx) return;
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(collect($dataKelas ?? [])->pluck('nama')) !!},
                datasets: [{
                    label: 'Skor',
                    data: [
                        @foreach(($dataKelas ?? []) as $kelas)
                            @php
                                $lp = $kelas->penilaianTerakhir;
                                echo $lp ? (($lp->skor_lantai ?? 0) + ($lp->skor_meja ?? 0) + ($lp->skor_jendela ?? 0) + ($lp->skor_papan ?? 0)) : 0;
                            @endphp,
                        @endforeach
                    ],
                    backgroundColor: '#00E0FF', borderColor: '#000', borderWidth: 4, borderRadius: 8
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 4, grid: { color: '#000' }, ticks: { font: { weight: 'bold' } } },
                    x: { ticks: { font: { weight: 'bold' } } }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endsection