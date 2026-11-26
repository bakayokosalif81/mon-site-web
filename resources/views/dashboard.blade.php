<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Tableau de bord</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-2">Bienvenue, {{ Auth::user()->name }} !</h3>
                <p class="text-gray-600 mb-6">Voici un aperçu de votre activité sur le site.</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-indigo-50 rounded-lg p-5">
                        <div class="text-3xl font-bold text-indigo-600">{{ $userMessages ?? 0 }}</div>
                        <div class="text-sm text-gray-600 mt-1">Messages envoyés</div>
                    </div>
                    <div class="bg-purple-50 rounded-lg p-5">
                        <div class="text-3xl font-bold text-purple-600">1</div>
                        <div class="text-sm text-gray-600 mt-1">Compte actif</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-5">
                        <div class="text-3xl font-bold text-green-600">{{ $productCount ?? 0 }}</div>
                        <div class="text-sm text-gray-600 mt-1">Produits disponibles</div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-500">
                        Me contacter
                    </a>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-50">
                        Modifier mon profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
