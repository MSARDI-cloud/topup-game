<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Transaksi / Pesanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Kode & User</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Game & Paket</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Target ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Total & Pembayaran</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Aksi Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="font-bold text-indigo-600">{{ $order->order_code }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->user->name ?? 'Guest' }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-semibold">{{ $order->diamondPackage->game->title ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->diamondPackage->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-4 font-mono font-semibold text-gray-700">
                                        {{ $order->target_user_id }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-bold text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                                        <div class="text-xs text-gray-400">{{ $order->payment_method }} ({{ $order->payment_code }})</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full uppercase
                                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800 
                                            @elseif($order->status == 'antrian') bg-blue-100 text-blue-800
                                            @elseif($order->status == 'diterima') bg-purple-100 text-purple-800
                                            @elseif($order->status == 'selesai') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                           <select name="status" class="text-xs border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md p-1 bg-white text-gray-900 font-semibold">
    <option value="pending" class="text-gray-900 bg-white" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
    <option value="antrian" class="text-gray-900 bg-white" {{ $order->status == 'antrian' ? 'selected' : '' }}>Antrian</option>
    <option value="diterima" class="text-gray-900 bg-white" {{ $order->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
    <option value="selesai" class="text-gray-900 bg-white" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
    <option value="ditolak" class="text-gray-900 bg-white" {{ $order->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
</select>
                                            <button type="submit" class="px-2 py-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded text-xs">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada transaksi masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>