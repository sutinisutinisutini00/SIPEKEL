<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-3">{{ __('Log in') }}</x-primary-button>
        </div>
    </form>

    {{-- FITUR PINTU PINTAS LOGIN (QUICK LOGIN) --}}
    <div class="mt-10 p-6 border-4 border-black bg-yellow-400 shadow-[8px_8px_0px_#000]">
        <h3 class="font-black uppercase italic mb-2 text-center text-sm">Pilih Akun Demo</h3>
        <p class="text-[8px] font-bold text-center mb-4 uppercase">*Sekali klik langsung masuk dashboard</p>
        
        <div class="grid grid-cols-1 gap-3">
            @php 
                // Mengambil user dan memastikan role ditampilkan dengan benar
                $users = \App\Models\User::orderBy('role', 'asc')->get(); 
            @endphp

            @foreach($users as $user)
                <a href="{{ route('dev.login', $user->id) }}" 
                   class="bg-white border-2 border-black p-3 font-black uppercase text-[10px] flex justify-between items-center hover:bg-black hover:text-white transition-all shadow-[4px_4px_0px_#000] active:translate-y-1 active:shadow-none">
                   
                   <div class="flex flex-col">
                       <span>{{ $user->name }}</span>
                       <span class="text-[8px] opacity-50">{{ $user->email }}</span>
                   </div>

                   @php
                       // Warna label berbeda tiap role agar keren
                       $warnaRole = 'bg-blue-600';
                       if($user->role == 'admin') $warnaRole = 'bg-red-600';
                       if($user->role == 'osis') $warnaRole = 'bg-green-600';
                   @endphp

                   <span class="{{ $warnaRole }} text-white px-2 py-1 text-[8px] border border-black">
                       {{ strtoupper($user->role ?? 'siswa') }}
                   </span>
                </a>
            @endforeach
        </div>
    </div>
</x-guest-layout>