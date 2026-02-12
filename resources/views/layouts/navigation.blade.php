<nav x-data="{ open: false }" class="bg-white border-b-4 border-black sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black italic tracking-tighter text-black no-underline">
                        E-SISWA<span class="text-blue-600">.</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="font-black uppercase text-xs tracking-widest text-black">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')" class="font-black uppercase text-xs tracking-widest text-black">
                        Data Siswa
                    </x-nav-link>

                    <x-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')" class="font-black uppercase text-xs tracking-widest text-black">
                        Data Kelas
                    </x-nav-link>

                    {{-- PENILAIAN KEBERSIHAN --}}
                    <x-nav-link :href="route('penilaian')" :active="request()->routeIs('penilaian')" class="font-black uppercase text-xs tracking-widest text-black">
                        Penilaian Kelas
                    </x-nav-link>

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border-2 border-black text-sm font-black rounded-lg text-gray-500 bg-white hover:text-black focus:outline-none transition shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="font-bold">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="font-bold text-red-600">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
