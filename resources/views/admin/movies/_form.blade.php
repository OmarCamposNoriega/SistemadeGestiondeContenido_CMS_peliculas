<div class="space-y-6">
    {{-- Título --}}
    <div>
        <x-input-label for="title" :value="__('Título')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
            :value="old('title', $movie->title ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    {{-- Descripción --}}
    <div>
        <x-input-label for="description" :value="__('Descripción')" />
        <textarea id="description" name="description" rows="4" required minlength="20"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('description', $movie->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    {{-- Género y Director --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-input-label for="genre" :value="__('Género')" />
            <x-text-input id="genre" name="genre" type="text" class="mt-1 block w-full"
                :value="old('genre', $movie->genre ?? '')" required />
            <x-input-error :messages="$errors->get('genre')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="director" :value="__('Director')" />
            <x-text-input id="director" name="director" type="text" class="mt-1 block w-full"
                :value="old('director', $movie->director ?? '')" required />
            <x-input-error :messages="$errors->get('director')" class="mt-2" />
        </div>
    </div>

    {{-- Año --}}
    <div>
        <x-input-label for="year" :value="__('Año')" />
        <x-text-input id="year" name="year" type="number" class="mt-1 block w-full md:w-48"
            :value="old('year', $movie->year ?? '')" min="1888" max="{{ date('Y') + 1 }}" required />
        <x-input-error :messages="$errors->get('year')" class="mt-2" />
    </div>

    {{-- Imagen --}}
    <div>
        <x-input-label for="image" :value="__('Imagen (opcional)')" />
        <input type="file" name="image" id="image" accept="image/*"
            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        <x-input-error :messages="$errors->get('image')" class="mt-2" />

        @if(isset($movie) && $movie->image)
            <div class="mt-2">
                <p class="text-sm text-gray-500 mb-1">Imagen actual:</p>
                <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}" class="w-32 h-32 object-cover rounded">
            </div>
        @endif
    </div>
</div>
