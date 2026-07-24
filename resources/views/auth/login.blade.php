<x-guest-layout>
    {{-- Seluruh Layar Full Gelap --}}
    <div class="min-h-screen w-full flex flex-col justify-center items-center bg-gray-950 text-gray-100 px-4">
        
        <!-- Logo / Brand -->
        <div class="mb-8 text-center">
            <a href="/" class="text-3xl font-extrabold tracking-wider text-white">
                GAMETOPUP<span class="text-indigo-500">.</span>
            </a>
            <p class="text-xs text-gray-400 mt-2">Masuk untuk mengakses akun kamu</p>
        </div>

        <!-- Form Login Container -->
        <div class="w-full max-w-md p-8 bg-gray-900 border border-gray-800 rounded-2xl shadow-xl">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="w-full px-4 py-2.5 bg-gray-950 border border-gray-800 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-4 py-2.5 bg-gray-950 border border-gray-800 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" 
                            class="rounded border-gray-800 bg-gray-950 text-indigo-600 focus:ring-indigo-500">
                        <span class="ms-2 text-gray-400">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-indigo-400 hover:text-indigo-300 transition">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <!-- Button -->
                <button type="submit" 
                    class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-xl transition shadow-lg shadow-indigo-600/20">
                    LOG IN
                </button>
            </form>

            @if (Route::has('register'))
                <div class="mt-6 text-center text-xs text-gray-500">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-medium">Daftar</a>
                </div>
            @endif
        </div>

        <a href="/" class="mt-6 text-xs text-gray-500 hover:text-gray-300 transition">
            &larr; Kembali ke Beranda
        </a>
    </div>
</x-guest-layout>