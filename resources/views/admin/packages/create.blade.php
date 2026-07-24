<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Paket Diamond') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-200 overflow-hidden shadow-sm sm:rounded-xl p-6">
            <form action="{{ route('admin.packages.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Pilih Game -->
                <div>
                    <label for="game_id" class="block text-sm font-bold text-gray-900 mb-1">Pilih Game</label>
                    <select id="game_id" name="game_id" required
                        class="mt-1 block w-full bg-white text-gray-900 font-semibold border border-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-lg p-2.5 shadow-sm outline-none">
                        <option value="" class="bg-white text-gray-900">-- Pilih Game --</option>
                        @foreach ($games as $game)
                            <option value="{{ $game->id }}" class="bg-white text-gray-900" {{ old('game_id') == $game->id ? 'selected' : '' }}>
                                {{ $game->title }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('game_id')" class="mt-2" />
                </div>

                <!-- Nama Paket -->
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-900 mb-1">Nama Paket</label>
                    <input id="name" name="name" type="text" placeholder="Contoh: 100 Diamonds / Weekly Pass" required value="{{ old('name') }}"
                        class="mt-1 block w-full bg-white text-gray-900 font-semibold placeholder-gray-400 border border-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-lg p-2.5 shadow-sm outline-none">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Jumlah Diamond -->
                <div>
                    <label for="amount" class="block text-sm font-bold text-gray-900 mb-1">Jumlah Diamond</label>
                    <input id="amount" name="amount" type="number" placeholder="Contoh: 100" required value="{{ old('amount') }}"
                        class="mt-1 block w-full bg-white text-gray-900 font-semibold placeholder-gray-400 border border-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-lg p-2.5 shadow-sm outline-none">
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <!-- Harga (Rp) -->
                <div>
                    <label for="price" class="block text-sm font-bold text-gray-900 mb-1">Harga (Rp)</label>
                    <input id="price" name="price" type="number" placeholder="Contoh: 25000" required value="{{ old('price') }}"
                        class="mt-1 block w-full bg-white text-gray-900 font-semibold placeholder-gray-400 border border-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-lg p-2.5 shadow-sm outline-none">
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-4 pt-2">
                    <a href="{{ route('admin.packages.index') }}" class="text-gray-700 hover:text-black font-semibold text-sm hover:underline">Batal</a>
                    <x-primary-button>Simpan Paket</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>
    </div>
</x-app-layout>