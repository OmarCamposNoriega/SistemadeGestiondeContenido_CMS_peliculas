<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Volver --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm text-indigo-600 hover:text-indigo-800 mb-6 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver al catálogo
        </a>

        {{-- Card principal --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="md:flex">
                {{-- Imagen --}}
                @if($movie->image)
                    <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}"
                        class="w-full md:w-80 aspect-[2/3] object-cover">
                @else
                    <div class="w-full md:w-80 aspect-[2/3] bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2"/>
                        </svg>
                    </div>
                @endif

                {{-- Info --}}
                <div class="p-8 flex-1">
                    <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                        {{ $movie->genre }}
                    </span>
                    <h1 class="text-3xl font-extrabold text-gray-900">{{ $movie->title }}</h1>

                    <div class="mt-3 flex items-center gap-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $movie->year }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            {{ $movie->director }}
                        </span>
                    </div>

                    {{-- Estrellas visuales --}}
                    <div class="mt-4 flex items-center gap-2">
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($movie->averageRating()))
                                    <svg class="w-5 h-5 text-amber-400 fill-amber-400" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                        <span class="text-sm font-semibold text-gray-700">{{ $movie->averageRating() }} / 5</span>
                        <span class="text-sm text-gray-400">({{ $movie->reviews->count() }} {{ Str::plural('reseña', $movie->reviews->count()) }})</span>
                    </div>

                    <p class="mt-5 text-gray-700 leading-relaxed">{{ $movie->description }}</p>
                </div>
            </div>
        </div>

        {{-- Reseñas --}}
        <div class="mt-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                Reseñas
                <span class="text-lg font-normal text-gray-400">({{ $movie->reviews->count() }})</span>
            </h2>

            @if($movie->reviews->count())
                <div class="space-y-4">
                    @foreach ($movie->reviews as $review)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-800 text-sm">{{ $review->user->name }}</span>
                                        <span class="text-xs text-gray-400 ml-2">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400 fill-amber-400' : 'text-gray-200 fill-gray-200' }}" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="mt-3 text-gray-600 text-sm leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <p class="text-gray-500">No hay reseñas aún. Sé el primero en opinar.</p>
                </div>
            @endif
        </div>

        {{-- Formulario de reseña --}}
        @auth
            <div class="mt-8 bg-white rounded-2xl shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-5">Dejar una reseña</h3>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('reviews.store', $movie) }}" method="POST">
                    @csrf

                    {{-- Estrellas seleccionables --}}
                    <div class="mb-5">
                        <x-input-label for="rating" :value="__('Calificación')" />
                        <div class="mt-2 flex items-center gap-1" id="star-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" class="hidden star-radio" {{ old('rating') == $i ? 'checked' : '' }} required>
                                    <svg class="w-8 h-8 text-gray-300 transition-colors star-svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </label>
                            @endfor
                        </div>
                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="comment" :value="__('Comentario')" />
                        <textarea name="comment" id="comment" rows="4" required minlength="10"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="¿Qué te pareció esta película?">{{ old('comment') }}</textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition-colors">
                        Enviar reseña
                    </button>
                </form>
            </div>
        @else
            <div class="mt-8 bg-white rounded-2xl shadow-lg p-8 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <p class="text-gray-500">
                    <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:text-indigo-800">Inicia sesión</a>
                    para dejar una reseña.
                </p>
            </div>
        @endauth
    </div>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-gray-400 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-sm">
            <p>Catálogo de Películas — Proyecto de Desarrollo de Aplicaciones en Internet</p>
            <p class="mt-1">TECSUP · CICLO-3</p>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = document.querySelectorAll('#star-rating label');
            const inputs = document.querySelectorAll('.star-radio');
            const svgs = document.querySelectorAll('.star-svg');

            function updateStars(value) {
                svgs.forEach((svg, index) => {
                    if (index < value) {
                        svg.classList.add('text-amber-400');
                        svg.classList.remove('text-gray-300');
                    } else {
                        svg.classList.remove('text-amber-400');
                        svg.classList.add('text-gray-300');
                    }
                });
            }

            labels.forEach((label, index) => {
                label.addEventListener('mouseenter', () => updateStars(index + 1));
                label.addEventListener('mouseleave', () => {
                    const checkedInput = document.querySelector('.star-radio:checked');
                    updateStars(checkedInput ? checkedInput.value : 0);
                });
            });
            
            inputs.forEach(input => {
                input.addEventListener('change', () => updateStars(input.value));
            });
            
            // Initial state (if there's an old value after validation error)
            const checkedInput = document.querySelector('.star-radio:checked');
            if (checkedInput) updateStars(checkedInput.value);
        });
    </script>
</x-app-layout>
