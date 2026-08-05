<x-app-layout>
    {{-- Hero Section --}}
    <div class="bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">
                Catálogo de Películas
            </h1>
            <p class="mt-3 text-lg text-indigo-200 max-w-2xl mx-auto">
                Explora nuestra colección, descubre nuevas historias y comparte tus opiniones.
            </p>

            {{-- Buscador integrado en hero --}}
            <div class="mt-8 max-w-xl mx-auto">
                <form action="{{ route('home') }}" method="GET" class="flex gap-2">
                    <input type="text" name="buscar"
                        placeholder="Buscar por título o género..."
                        value="{{ request('buscar') }}"
                        class="flex-1 rounded-lg border-0 py-3 px-4 text-gray-900 shadow-lg focus:ring-2 focus:ring-white/50 placeholder:text-gray-400">
                    <button type="submit"
                        class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg shadow-lg hover:bg-indigo-50 transition-colors">
                        Buscar
                    </button>
                    @if(request('buscar'))
                        <a href="{{ route('home') }}"
                            class="px-4 py-3 bg-white/20 text-white rounded-lg hover:bg-white/30 transition-colors">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- Contenido principal --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        @if(request('buscar'))
            <p class="mb-6 text-gray-600">
                Resultados para <span class="font-semibold text-gray-800">"{{ request('buscar') }}"</span>
                — {{ $movies->total() }} {{ Str::plural('película', $movies->total()) }}
            </p>
        @endif

        @if($movies->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($movies as $movie)
                    <a href="{{ route('movies.show', $movie) }}"
                        class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        @if($movie->image)
                            <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}"
                                class="w-full aspect-[2/3] object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full aspect-[2/3] bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2"/>
                                </svg>
                            </div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-bold text-gray-900 text-lg leading-tight line-clamp-1">{{ $movie->title }}</h3>
                                <span class="shrink-0 inline-flex items-center gap-1 text-sm text-amber-600 font-semibold">
                                    <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    {{ $movie->averageRating() }}
                                </span>
                            </div>
                            <div class="mt-2 flex items-center gap-2 flex-wrap">
                                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                    {{ $movie->genre }}
                                </span>
                                <span class="text-sm text-gray-500">{{ $movie->year }}</span>
                            </div>
                            <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ $movie->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $movies->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2"/>
                </svg>
                <p class="text-gray-500 text-lg">No hay películas disponibles.</p>
            </div>
        @endif
    </div>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-gray-400 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-sm">
            <p>Catálogo de Películas — Proyecto de Desarrollo de Aplicaciones en Internet</p>
            <p class="mt-1">TECSUP · CICLO-3</p>
        </div>
    </footer>
</x-app-layout>
