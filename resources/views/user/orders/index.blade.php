<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-400 tracking-wide uppercase flex items-center gap-2">
            📜 Riwayat Pesanan Saya
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-950 min-h-screen text-slate-200">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-800 text-sm">
                        <thead class="bg-slate-950">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-slate-400">Kode Trx</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-400">Game & Paket</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-400">Target User ID</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-400">Total Harga</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-400">Status</th>
                                <th class="px-4 py-3 text-center font-semibold text-slate-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-slate-950/50 transition">
                                    <td class="px-4 py-4 font-mono font-bold text-blue-400">
                                        {{ $order->order_code }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-bold text-white">{{ $order->diamondPackage->game->title ?? '-' }}</div>
                                        <div class="text-xs text-slate-400">{{ $order->diamondPackage->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-4 font-mono text-slate-300">
                                        {{ $order->target_user_id }}
                                    </td>
                                    <td class="px-4 py-4 font-bold text-emerald-400">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full uppercase
                                            @if($order->status == 'pending') bg-amber-500/20 text-amber-400 border border-amber-500/30 
                                            @elseif($order->status == 'antrian') bg-blue-500/20 text-blue-400 border border-blue-500/30
                                            @elseif($order->status == 'diterima') bg-purple-500/20 text-purple-400 border border-purple-500/30
                                            @elseif($order->status == 'selesai') bg-emerald-500/20 text-emerald-400 border border-emerald-500/30
                                            @else bg-rose-500/20 text-rose-400 border border-rose-500/30 @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <a href="{{ route('orders.show', $order->id) }}" class="inline-block px-4 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-lg text-xs transition">
                                            Detail Bayar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                        Belum ada riwayat pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>