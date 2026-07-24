<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-400 tracking-wide uppercase">
            ⚡ Top Up {{ $game->title }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-950 min-h-screen text-slate-200">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('orders.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Langkah 1: Input ID Game -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-sm">
                    <h3 class="text-base font-bold text-blue-400 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-blue-600/20 text-blue-400 flex items-center justify-center text-xs border border-blue-500/30">1</span>
                        Masukkan User ID Game
                    </h3>
                    <div>
                        <x-input-label for="target_user_id" value="User ID & Zone ID / Server" class="text-slate-300 mb-2" />
                        <input id="target_user_id" name="target_user_id" type="text" class="mt-1 block w-full bg-slate-950 border border-slate-800 text-white rounded-xl focus:border-blue-500 focus:ring-blue-500 placeholder-slate-600 p-3 text-sm" placeholder="Contoh: 12345678 (2001)" required value="{{ old('target_user_id') }}" />
                        <x-input-error :messages="$errors->get('target_user_id')" class="mt-2" />
                    </div>
                </div>

                <!-- Langkah 2: Pilih Nominal Paket -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-sm">
                    <h3 class="text-base font-bold text-blue-400 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-blue-600/20 text-blue-400 flex items-center justify-center text-xs border border-blue-500/30">2</span>
                        Pilih Nominal Top Up
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @forelse ($game->diamondPackages as $package)
                            <label class="bg-slate-950 border border-slate-800 hover:border-blue-500/50 rounded-xl p-4 flex items-center justify-between cursor-pointer transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-950/30 group">
                                <div>
                                    <div class="font-bold text-white text-sm group-hover:text-blue-400 transition">{{ $package->name }}</div>
                                    <div class="text-xs font-semibold text-emerald-400 mt-1">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                                </div>
                                <input type="radio" name="diamond_package_id" value="{{ $package->id }}" class="text-blue-600 focus:ring-blue-500 bg-slate-900 border-slate-700" required>
                            </label>
                        @empty
                            <div class="col-span-full text-slate-500 text-sm">Belum ada paket diamond untuk game ini.</div>
                        @endforelse
                    </div>
                    <x-input-error :messages="$errors->get('diamond_package_id')" class="mt-2" />
                </div>

                <!-- Langkah 3: Pilih Metode Pembayaran -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-sm">
                    <h3 class="text-base font-bold text-blue-400 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-blue-600/20 text-blue-400 flex items-center justify-center text-xs border border-blue-500/30">3</span>
                        Pilih Metode Pembayaran
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="bg-slate-950 border border-slate-800 hover:border-blue-500/50 rounded-xl p-4 flex items-center justify-between cursor-pointer transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-950/30">
                            <div>
                                <div class="font-bold text-white text-sm">QRIS (All Payment)</div>
                                <div class="text-xs text-slate-400 mt-0.5">Gopay, OVO, Dana, ShopeePay</div>
                            </div>
                            <input type="radio" name="payment_method" value="QRIS" class="text-blue-600 focus:ring-blue-500 bg-slate-900 border-slate-700" required>
                        </label>

                        <label class="bg-slate-950 border border-slate-800 hover:border-blue-500/50 rounded-xl p-4 flex items-center justify-between cursor-pointer transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-950/30">
                            <div>
                                <div class="font-bold text-white text-sm">Virtual Account Bank</div>
                                <div class="text-xs text-slate-400 mt-0.5">BCA, Mandiri, BNI, BRI</div>
                            </div>
                            <input type="radio" name="payment_method" value="VA_BANK" class="text-blue-600 focus:ring-blue-500 bg-slate-900 border-slate-700">
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl shadow-md transition text-sm tracking-wide">
                        Checkout Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>