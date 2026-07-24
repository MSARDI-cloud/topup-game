<<<<<<< HEAD
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameTopUp — Fast & Reliable</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 font-sans antialiased selection:bg-indigo-500 selection:text-white">

    <div class="min-h-screen flex flex-col justify-between max-w-5xl mx-auto px-6 py-8">
        
        <!-- Header / Navigation -->
        <header class="flex justify-between items-center">
            <a href="/" class="text-xl font-bold tracking-wider text-white">
                GAMETOPUP<span class="text-indigo-500">.</span>
            </a>

            <nav class="flex items-center space-x-6 text-sm font-medium">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-full transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-white text-gray-900 font-semibold rounded-full hover:bg-gray-200 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <!-- Main Content / Minimalist Hero -->
        <main class="my-auto py-16 text-center max-w-2xl mx-auto">
            <span class="px-3 py-1 text-xs font-semibold tracking-wider text-indigo-400 bg-indigo-950/60 border border-indigo-800/50 rounded-full">
                INSTANT TOP UP 24/7
            </span>
            
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight mt-6 mb-4 text-white">
                Top up game instan, tanpa ribet.
            </h1>
            
            <p class="text-gray-400 text-base sm:text-lg mb-8 leading-relaxed">
                Layanan pengisian diamond & voucher game tercepat dengan harga terbaik.
            </p>

            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm rounded-lg transition shadow-lg shadow-indigo-600/20">
                    Mulai Top Up
                </a>
            </div>
        </main>

        <!-- Footer Minimalis -->
        <footer class="text-center text-xs text-gray-600 border-t border-gray-900 pt-6">
            &copy; {{ date('Y') }} GameTopUp. All rights reserved.
        </footer>

    </div>

</body>
</html>
=======
<x-layout>
    <x-slot:title>
        Welcome to Chirper
    </x-slot:title>

    <div class="max-w-2xl mx-auto px-4">
        <div class="card bg-base-100/10 backdrop-blur-md border border-white/5 shadow-2xl mt-8">
            <div class="card-body items-center text-center p-10">
                
                <div class="flex flex-col items-center gap-2">
                    <span class="text-7xl mb-4 inline-block animate-float">
                        🐦
                    </span> 
                     <h1 class="text-4xl font-extrabold tracking-tight text-base-content transition-colors duration-300">
                     Welcome to Chirper!
                    </h1>
                </div>
                
                <p class="mt-4 text-lg text-slate-400 max-w-sm leading-relaxed">
                    Mulai Pengalaman Terbaikmu untuk menikmati hidup !!!
                </p>

                <div class="card-actions mt-10">
                    <a href="/register" class="btn btn-primary btn-wide btn-md rounded-full shadow-lg shadow-primary/20 hover:scale-105 transition-all duration-300 group">
                        Get Started !!!
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-layout>
>>>>>>> 7271e42f285c4534a48eb48ea7641a2bfd096c31
