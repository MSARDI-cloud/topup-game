<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-400 tracking-wide uppercase flex items-center gap-2">
            🎮 Katalog Game Top-Up
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-950 min-h-screen text-slate-200">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($games as $game)
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:border-blue-500/50 hover:shadow-lg hover:shadow-blue-500/10 transition duration-300 flex flex-col justify-between group">
                        <div>
                            {{-- Container Gambar Game --}}
                            @if ($game->image)
                                <div class="w-full h-48 overflow-hidden bg-slate-950">
                                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                            @else
                                <div class="w-full h-48 bg-slate-950 flex items-center justify-center text-slate-600 font-medium text-sm">
                                    Tanpa Gambar
                                </div>
                            @endif
                            
                            {{-- Detail Singkat Game --}}
                            <div class="p-5">
                                <h3 class="font-bold text-lg text-white group-hover:text-blue-400 transition">{{ $game->title }}</h3>
                                <p class="text-xs text-slate-400 mt-1">{{ $game->developer }}</p>
                            </div>
                        </div>

                        {{-- Tombol Top Up --}}
                        <div class="p-5 pt-0">
                            <a href="{{ route('katalog.show', $game->slug) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2.5 rounded-xl text-sm transition tracking-wide">
                                Top Up Sekarang
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-slate-900 border border-slate-800 p-8 rounded-2xl text-center text-slate-400">
                        Belum ada game yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>