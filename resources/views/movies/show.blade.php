<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Info de la película --}}
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                <div class="md:flex">
                    @if($movie->image)
                        <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}" class="w-full md:w-64 h-64 object-cover">
                    @else
                        <div class="w-full md:w-64 h-64 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">Sin imagen</span>
                        </div>
                    @endif
                    <div class="p-6 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $movie->title }}</h1>
                        <div class="mt-2 flex items-center gap-4 text-sm text-gray-500">
                            <span>{{ $movie->genre }}</span>
                            <span>·</span>
                            <span>{{ $movie->year }}</span>
                            <span>·</span>
                            <span>{{ $movie->director }}</span>
                        </div>
                        <div class="mt-3 text-yellow-600 font-semibold">
                            ★ {{ $movie->averageRating() }} / 5
                        </div>
                        <p class="mt-4 text-gray-700">{{ $movie->description }}</p>
                    </div>
                </div>
            </div>

            {{-- Volver --}}
            <div class="mb-6">
                <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-800">
                    ← Volver al catálogo
                </a>
            </div>

            {{-- Reseñas --}}
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                    Reseñas ({{ $movie->reviews->count() }})
                </h2>

                @if($movie->reviews->count())
                    <div class="space-y-4">
                        @foreach ($movie->reviews as $review)
                            <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-gray-800">{{ $review->user->name }}</span>
                                    <span class="text-yellow-600 text-sm">★ {{ $review->rating }}/5</span>
                                </div>
                                <p class="mt-1 text-gray-600 text-sm">{{ $review->comment }}</p>
                                <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No hay reseñas aún. Sé el primero en opinar.</p>
                @endif
            </div>

            {{-- Formulario de reseña (solo autenticados) --}}
            @auth
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Dejar una reseña</h2>

                    @if(session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('reviews.store', $movie) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="rating" :value="__('Rating (1-5)')" />
                            <select name="rating" id="rating" required
                                class="mt-1 block w-32 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">--</option>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                            <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="comment" :value="__('Comentario')" />
                            <textarea name="comment" id="comment" rows="3" required minlength="10"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Escribe tu reseña...">{{ old('comment') }}</textarea>
                            <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                        </div>

                        <x-primary-button>{{ __('Enviar reseña') }}</x-primary-button>
                    </form>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <p class="text-gray-500">
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800">Inicia sesión</a>
                        para dejar una reseña.
                    </p>
                </div>
            @endauth
        </div>
    </div>
</x-app-layout>
