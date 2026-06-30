<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catálogo de Películas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Buscador --}}
            <div class="mb-6">
                <form action="{{ route('home') }}" method="GET" class="flex gap-2">
                    <input type="text" name="buscar"
                        placeholder="Buscar por título o género..."
                        value="{{ request('buscar') }}"
                        class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <x-primary-button>Buscar</x-primary-button>
                    @if(request('buscar'))
                        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 rounded-md text-gray-700 hover:bg-gray-400">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            {{-- Listado de películas --}}
            @if($movies->count())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($movies as $movie)
                        <a href="{{ route('movies.show', $movie) }}" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            @if($movie->image)
                                <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-400">Sin imagen</span>
                                </div>
                            @endif
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 truncate">{{ $movie->title }}</h3>
                                <p class="text-sm text-gray-500">{{ $movie->genre }} · {{ $movie->year }}</p>
                                <p class="text-sm text-yellow-600 mt-1">
                                    ★ {{ $movie->averageRating() }} / 5
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $movies->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500">No hay películas disponibles.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
