<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Paket Diamond') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
    <!-- Label dibuat tegas berwarna gelap -->
    <label for="game_id" class="block text-sm font-bold text-gray-800 mb-1">
        Pilih Game
    </label>

    <!-- Select & Option ditegaskan warna background putih dan teks hitam (text-gray-900) -->
    <select id="game_id" name="game_id" class="mt-1 block w-full  text-gray-900 font-semibold border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        <option value="" class="text-black-500">-- Pilih Game --</option>
        @foreach ($games as $game)
            <option value="{{ $game->id }}" class=" text-gray-900" {{ old('game_id', $package->game_id ?? '') == $game->id ? 'selected' : '' }}>
                {{ $game->title }}
            </option>
        @endforeach
    </select>

    <x-input-error :messages="$errors->get('game_id')" class="mt-2" />
</div>

                    <div>
                        <x-input-label for="name" value="Nama Paket" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required value="{{ old('name', $package->name) }}" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="amount" value="Jumlah Diamond" />
                        <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" required value="{{ old('amount', $package->amount) }}" />
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Harga (Rp)" />
                        <x-text-input id="price" name="price" type="number" class="mt-1 block w-full" required value="{{ old('price', $package->price) }}" />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('admin.packages.index') }}" class="text-gray-600 hover:underline text-sm">Batal</a>
                        <x-primary-button>Update Paket</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>