<x-app-layout>
    <!-- Hero -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold mb-4">
                {{ config('app.name') }}
            </h1>
            <p class="text-lg sm:text-xl text-indigo-100 max-w-2xl mx-auto">
                Découvrez mes logiciels et produits. Inscrivez-vous pour me contacter
                et échanger sur vos projets.
            </p>
            @guest
                <div class="mt-8 flex justify-center space-x-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-white text-indigo-700 rounded-lg font-semibold hover:bg-indigo-50 transition">
                        Créer un compte
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 border-2 border-white text-white rounded-lg font-semibold hover:bg-white hover:text-indigo-700 transition">
                        Connexion
                    </a>
                </div>
            @endguest
        </div>
    </div>

    <!-- Produits -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Dernières publications</h2>
            @admin
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-500">
                    + Nouvelle publication
                </a>
            @endadmin
        </div>

        @if($products->isEmpty())
            <p class="text-gray-500 text-center py-12">Aucune publication pour le moment. Revenez bientôt !</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <div class="h-40 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                            @if($product->image_path)
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->title }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-4xl font-bold text-indigo-300">{{ strtoupper(substr($product->title, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="inline-block px-2 py-1 text-xs font-semibold text-indigo-600 bg-indigo-100 rounded">{{ $product->category }}</span>
                                @if($product->version)
                                    <span class="text-xs text-gray-500">v{{ $product->version }}</span>
                                @endif
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                <a href="{{ route('product.show', $product) }}" class="hover:text-indigo-600">
                                    {{ $product->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $product->description }}</p>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('product.show', $product) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                    Voir détails →
                                </a>
                                @if($product->demo_link)
                                    <a href="{{ $product->demo_link }}" target="_blank" class="text-sm font-medium text-gray-500 hover:text-gray-700">Démo</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Section contact CTA -->
    @guest
        <div class="bg-gray-50 border-t border-gray-200">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Vous voulez me contacter ?</h2>
                <p class="text-gray-600 mb-6">Créez un compte gratuit pour accéder à votre profil et m'envoyer un message.</p>
                <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-500 transition">
                    Créer mon compte
                </a>
            </div>
        </div>
    @endguest
</x-app-layout>
