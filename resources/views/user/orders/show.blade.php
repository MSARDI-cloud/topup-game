<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-cyan-400 tracking-wide uppercase">
            Detail Pesanan #{{ $order->order_code }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl space-y-6">
                <div class="flex justify-between items-center border-b border-slate-800 pb-4">
                    <div>
                        <span class="text-xs text-slate-400 uppercase tracking-wider block mb-1">Status Pesanan</span>
                        <span class="px-3.5 py-1 text-xs font-bold rounded-full uppercase tracking-wider
                            @if($order->status == 'pending') bg-amber-500/20 text-amber-400 border border-amber-500/30 
                            @elseif($order->status == 'antrian') bg-blue-500/20 text-blue-400 border border-blue-500/30
                            @elseif($order->status == 'diterima') bg-purple-500/20 text-purple-400 border border-purple-500/30
                            @elseif($order->status == 'selesai') bg-emerald-500/20 text-emerald-400 border border-emerald-500/30
                            @else bg-rose-500/20 text-rose-400 border border-rose-500/30 @endif">
                            {{ $order->status }}
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 uppercase tracking-wider block mb-1">Total Tagihan</span>
                        <span class="text-2xl font-black text-emerald-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 text-sm">
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800/80">
                        <span class="text-slate-400 text-xs block mb-1">Game</span>
                        <strong class="text-white text-base">{{ $order->diamondPackage->game->title }}</strong>
                    </div>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800/80">
                        <span class="text-slate-400 text-xs block mb-1">Paket Diamond</span>
                        <strong class="text-white text-base">{{ $order->diamondPackage->name }}</strong>
                    </div>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800/80">
                        <span class="text-slate-400 text-xs block mb-1">Target User ID</span>
                        <strong class="text-white text-base">{{ $order->target_user_id }}</strong>
                    </div>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800/80">
                        <span class="text-slate-400 text-xs block mb-1">Metode Pembayaran</span>
                        <strong class="text-white text-base">{{ $order->payment_method }}</strong>
                    </div>
                </div>

                <div class="p-6 bg-slate-950 rounded-xl border border-cyan-500/30 text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
                    <span class="text-xs text-slate-400 uppercase tracking-wider block mb-2">Kode Pembayaran / Virtual Account (Simulasi)</span>
                    <strong class="text-3xl font-mono text-cyan-400 tracking-widest select-all block my-2">{{ $order->payment_code }}</strong>
                    <p class="text-xs text-slate-500">Transfer nominal sesuai pesanan di atas menggunakan kode simulasi pembayaran tersebut.</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>