<x-app-layout>
    <x-slot name="header">
    <div class="flex justify-between items-center">
        <!-- 1. Teks Admin Control Panel di Sebelah Kiri -->
        <h2 class="font-semibold text-xl text-blue-400 tracking-wide uppercase flex items-center gap-2">
            ⚡ Admin Control Panel
        </h2>

        <!-- 2. Grup Tombol di Sebelah Kanan (Berdampingan Rapat) -->
        <div class="flex items-center gap-3">
            <a href="{{ route('export.pdf') }}" target="_blank" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl shadow-lg transition inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                EXPORT PDF
            </a>

            <a href="{{ route('admin.games.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl shadow-lg transition text-xs uppercase tracking-wide flex items-center gap-1">
                ➕ Tambah Game Baru
            </a>
        </div>
    </div>
</x-slot>

    <div class="bg-slate-950 min-h-screen text-slate-200 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
            
            <!-- 1. STATISTIK RINGKASAN (WIDGETS) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Game -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Total Game Active</p>
                        <h3 class="text-3xl font-black text-white mt-1">{{ $totalGames }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-600/20 text-blue-400 flex items-center justify-center text-2xl border border-blue-500/30">
                        🎮
                    </div>
                </div>

                <!-- Total Paket -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Total Paket Diamond</p>
                        <h3 class="text-3xl font-black text-white mt-1">{{ $totalPackages }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center text-2xl border border-indigo-500/30">
                        💎
                    </div>
                </div>

                <!-- Total Transaksi -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Total Pesanan</p>
                        <h3 class="text-3xl font-black text-white mt-1">{{ $totalOrders }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-600/20 text-emerald-400 flex items-center justify-center text-2xl border border-emerald-500/30">
                        🛒
                    </div>
                </div>
            </div>

            <!-- 2. QUICK SHORTCUTS -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl mb-8">
                <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                    🚀 Akses Cepat Kelola Sistem
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <a href="{{ route('admin.games.create') }}" class="p-4 bg-slate-950 hover:bg-slate-800 border border-slate-800 rounded-xl text-center transition group">
                        <span class="text-2xl block mb-1">➕</span>
                        <span class="text-xs font-bold text-slate-300 group-hover:text-blue-400">Tambah Game</span>
                    </a>
                    <a href="{{ route('admin.games.index') }}" class="p-4 bg-slate-950 hover:bg-slate-800 border border-slate-800 rounded-xl text-center transition group">
                        <span class="text-2xl block mb-1">⚙️</span>
                        <span class="text-xs font-bold text-slate-300 group-hover:text-blue-400">Kelola Game</span>
                    </a>
                    <a href="{{ route('admin.packages.index') }}" class="p-4 bg-slate-950 hover:bg-slate-800 border border-slate-800 rounded-xl text-center transition group">
                        <span class="text-2xl block mb-1">💎</span>
                        <span class="text-xs font-bold text-slate-300 group-hover:text-blue-400">Kelola Paket</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="p-4 bg-slate-950 hover:bg-slate-800 border border-slate-800 rounded-xl text-center transition group">
                        <span class="text-2xl block mb-1">📋</span>
                        <span class="text-xs font-bold text-slate-300 group-hover:text-blue-400">Semua Transaksi</span>
                    </a>
                </div>
            </div>

            

            <!-- 3. TRANSAKSI TERBARU -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-bold text-white">📦 Transaksi Terbaru</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs text-blue-400 hover:underline font-semibold">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-slate-950 text-slate-400 uppercase font-bold border-b border-slate-800">
                            <tr>
                                <th class="p-3">Kode Order</th>
                                <th class="p-3">User</th>
                                <th class="p-3">Game & Paket</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="p-3 font-mono font-bold text-blue-400">{{ $order->order_code }}</td>
                                    <td class="p-3">{{ $order->user->name ?? 'Guest' }}</td>
                                    <td class="p-3">{{ $order->game->title ?? '-' }} ({{ $order->diamondPackage->name ?? '-' }})</td>
                                    <td class="p-3 font-semibold text-white">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase {{ $order->status === 'success' ? 'bg-emerald-500/20 text-emerald-400' : ($order->status === 'pending' ? 'bg-amber-500/20 text-amber-400' : 'bg-rose-500/20 text-rose-400') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-slate-500">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            
        </div>
    </div>

</x-app-layout>