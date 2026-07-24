<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Game') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class=" overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" value="Judul Game" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required value="{{ old('title', $game->title) }}" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="developer" value="Developer Game" />
                        <x-text-input id="developer" name="developer" type="text" class="mt-1 block w-full" required value="{{ old('developer', $game->developer) }}" />
                        <x-input-error :messages="$errors->get('developer')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi" />
                        <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('description', $game->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="image" value="Gambar / Banner Game (Biarkan kosong jika tidak ingin diubah)" />
                        @if($game->image)
                            <img src="{{ asset('storage/' . $game->image) }}" class="w-20 h-20 object-cover my-2 rounded">
                        @endif
                        <input id="image" name="image" type="file" class="mt-1 block w-full text-sm text-gray-500 border border-gray-300 rounded-md p-2" />
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('admin.games.index') }}" class="text-gray-600 hover:underline text-sm">Batal</a>
                        <x-primary-button>Update Game</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>