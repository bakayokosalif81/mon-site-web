<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
            <h2 class="text-xl font-semibold text-gray-800">{{ $product->title }}</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- En-tête -->
            <div class="h-56 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                @if($product->image_path)
                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->title }}" class="h-full w-full object-cover">
                @else
                    <span class="text-6xl font-bold text-indigo-300">{{ strtoupper(substr($product->title, 0, 2)) }}</span>
                @endif
            </div>

            <div class="p-6">
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-block px-3 py-1 text-sm font-semibold text-indigo-600 bg-indigo-100 rounded">{{ $product->category }}</span>
                    @if($product->version)
                        <span class="text-sm text-gray-500">Version {{ $product->version }}</span>
                    @endif
                    <span class="text-sm text-gray-400">Publié le {{ $product->created_at->format('d/m/Y') }}</span>
                </div>

                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->title }}</h1>
                <p class="text-lg text-gray-600 mb-6">{{ $product->description }}</p>

                @if($product->content)
                    <div class="prose max-w-none text-gray-700 mb-8">
                        {!! nl2br(e($product->content)) !!}
                    </div>
                @endif

                <div class="flex flex-wrap gap-4 pt-6 border-t border-gray-200">
                    @if($product->download_link)
                        <a href="{{ $product->download_link }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-500 transition">
                            Télécharger
                        </a>
                    @endif
                    @if($product->demo_link)
                        <a href="{{ $product->demo_link }}" target="_blank" class="inline-flex items-center px-6 py-3 border-2 border-indigo-600 text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50 transition">
                            Voir la démo
                        </a>
                    @endif
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-600 rounded-lg font-semibold hover:bg-gray-50 transition">
                            Créer un compte pour me contacter
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
