<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Game') }}
        </h2>
    </x-slot>

   <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
    <table class="w-full border-collapse">
        <!-- HEADER TABEL -->
        <thead>
            <tr class="bg-gray-100 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">GAMBAR</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">JUDUL GAME</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">DEVELOPER</th>
                <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">AKSI</th>
            </tr>
        </thead>

        <!-- ISI TABEL -->
        <tbody class="divide-y divide-gray-200">
            @forelse ($games as $game)
                <tr class="hover:bg-gray-50 transition">
                    <!-- 1. Kolom GAMBAR -->
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($game->image)
                            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-14 h-14 object-cover rounded-lg shadow-sm">
                        @else
                            <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-500 font-bold">No Image</div>
                        @endif
                    </td>

                    <!-- 2. Kolom JUDUL GAME -->
                    <td class="px-4 py-3 font-bold text-gray-900 text-sm">
                        {{ $game->title }}
                    </td>

                    <!-- 3. Kolom DEVELOPER -->
                    <td class="px-4 py-3 font-medium text-gray-700 text-sm">
                        {{ $game->developer ?? '-' }}
                    </td>

                    <!-- 4. Kolom AKSI (Tombol Edit & Hapus) -->
                    <td class="px-4 py-3 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center gap-3">
                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.games.edit', $game->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold text-sm">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus game ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500 font-medium">
                        Belum ada data game.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</x-app-layout>