<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Película') }}: {{ $movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.movies._form')

                    <div class="flex items-center justify-between mt-6 pt-6 border-t">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-800">
                            ← Volver al panel
                        </a>
                        <x-primary-button>{{ __('Guardar Cambios') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
