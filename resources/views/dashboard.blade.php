<x-app-layout>
    <x-slot name="header">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-900/80 via-purple-900/50 to-gray-900 p-6 border border-indigo-500/20 shadow-2xl backdrop-blur-xl">
        <!-- Accent Glow di Background -->
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                    Selamat Datang Kembali, <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">{{ Auth::user()->name }}</span>! 
                </h2>
                <p class="text-sm text-gray-400 mt-1">
                    Kelola akun, transaksi, dan layanan top up kamu dalam satu panel ringkas.
                </p>
            </div>

            <!-- Badge Status Sistem/Server -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                System Online
            </div>
        </div>
    </div>
</x-slot>

    <div class="bg-slate-950 min-h-screen text-slate-200 pb-16">
        
        <!-- 1. SLIDER / BANNER PROMO UTAMA (INTERAKTIF) -->
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6" 
     x-data="{ 
        activeSlide: 1, 
        slides: [
            { id: 1, img: 'https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=1200&auto=format&fit=crop', title: 'Promo MLBB' },
            { id: 2, img: 'https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=1200&auto=format&fit=crop', title: 'Diskon Free Fire' },
            { id: 3, img: 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=1200&auto=format&fit=crop', title: 'Bonus Top Up PUBG' }
        ],
        timer: null
     }" 
     x-init="timer = setInterval(() => { activeSlide = activeSlide === slides.length ? 1 : activeSlide + 1 }, 4000)">
    
    <div class="relative overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 shadow-2xl h-56 sm:h-72 md:h-80">
        <!-- Container Gambar Slide -->
        <template x-for="slide in slides" :key="slide.id">
            <div x-show="activeSlide === slide.id" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 transform translate-x-full"
                 x-transition:enter-end="opacity-100 transform translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 transform translate-x-0"
                 x-transition:leave-end="opacity-0 transform -translate-x-full"
                 class="absolute inset-0 w-full h-full">
                <img :src="slide.img" :alt="slide.title" class="w-full h-full object-cover">
            </div>
        </template>
    </div>

    <!-- Indicator Dots (Bisa Diklik) -->
    <div class="flex justify-center items-center gap-2 mt-4">
        <template x-for="slide in slides" :key="slide.id">
            <button @click="activeSlide = slide.id" 
                    :class="activeSlide === slide.id ? 'w-6 bg-blue-500' : 'w-2.5 bg-slate-700 hover:bg-slate-500'" 
                    class="h-2.5 rounded-full transition-all duration-300 focus:outline-none">
            </button>
        </template>
    </div>
</div>

        <!-- 2. SECTION WEB STORE / KATALOG GAME -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-wider uppercase mb-6 flex items-center gap-2">
                🎮 WEB STORE
            </h1>

            <!-- Grid Game Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-5">
                @forelse ($games as $game)
                    <a href="{{ route('katalog.show', $game->slug) }}" class="group block bg-slate-900 border border-slate-800 rounded-xl overflow-hidden hover:border-blue-500 hover:scale-[1.03] transition duration-300 shadow-lg">
                        {{-- Aspect ratio persegi/portrait seperti Codashop --}}
                        <div class="w-full aspect-[3/4] overflow-hidden bg-slate-950 relative">
                            @if ($game->image)
                                <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-full object-cover group-hover:opacity-90 transition">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-600 text-xs font-semibold">
                                    No Image
                                </div>
                            @endif
                            {{-- Gradient Overlay halus di bagian bawah gambar --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>
                        </div>

                        {{-- Judul & Dev --}}
                        <div class="p-3 bg-slate-900">
                            <h3 class="font-bold text-sm text-white truncate group-hover:text-blue-400 transition">{{ $game->title }}</h3>
                            <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ $game->developer }}</p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-slate-900 border border-slate-800 p-8 rounded-xl text-center text-slate-400">
                        Belum ada game yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 3. FOOTER & CONTACT PERSON SINGKAT -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-slate-800 text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <p class="font-semibold text-slate-300">GameTopUp — Website Top-Up Tercepat & Terpercaya</p>
                <p class="mt-1 text-slate-500">Layanan Pelanggan (CS WhatsApp): +62 812-3456-7890</p>
            </div>
            <p class="text-slate-500">© 2026 GameTopUp. All rights reserved.</p>
        </div>

    </div>
</x-app-layout>