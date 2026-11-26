<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Tableau de bord administrateur</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Statistiques -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-5">
                <div class="text-3xl font-bold text-indigo-600">{{ $stats['products'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Publications</div>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <div class="text-3xl font-bold text-purple-600">{{ $stats['users'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Utilisateurs</div>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <div class="text-3xl font-bold text-blue-600">{{ $stats['messages'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Messages reçus</div>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <div class="text-3xl font-bold text-red-600">{{ $stats['unread'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Messages non lus</div>
            </div>
        </div>

        <!-- Raccourcis -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <a href="{{ route('admin.products.index') }}" class="bg-indigo-600 text-white rounded-lg p-5 hover:bg-indigo-500 transition">
                <div class="text-lg font-semibold">Gérer les publications</div>
                <div class="text-sm text-indigo-100 mt-1">Créer, modifier ou supprimer</div>
            </a>
            <a href="{{ route('admin.users.index') }}" class="bg-purple-600 text-white rounded-lg p-5 hover:bg-purple-500 transition">
                <div class="text-lg font-semibold">Gérer les utilisateurs</div>
                <div class="text-sm text-purple-100 mt-1">Comptes, rôles, mots de passe</div>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="bg-blue-600 text-white rounded-lg p-5 hover:bg-blue-500 transition">
                <div class="text-lg font-semibold">Messages reçus</div>
                <div class="text-sm text-blue-100 mt-1">Consulter et répondre</div>
            </a>
        </div>

        <!-- Derniers produits -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Dernières publications</h3>
                @if($recentProducts->isEmpty())
                    <p class="text-gray-500 text-sm">Aucune publication.</p>
                @else
                    <ul class="space-y-2">
                        @foreach($recentProducts as $product)
                            <li class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                <div>
                                    <span class="text-sm font-medium text-gray-900">{{ $product->title }}</span>
                                    <span class="text-xs text-gray-400 ml-2">{{ $product->created_at->format('d/m/Y') }}</span>
                                </div>
                                <span class="text-xs px-2 py-1 rounded {{ $product->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $product->is_published ? 'Publié' : 'Brouillon' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Derniers messages</h3>
                @if($recentMessages->isEmpty())
                    <p class="text-gray-500 text-sm">Aucun message.</p>
                @else
                    <ul class="space-y-2">
                        @foreach($recentMessages as $message)
                            <li class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                <div>
                                    <span class="text-sm font-medium text-gray-900">{{ $message->subject }}</span>
                                    <span class="text-xs text-gray-400 ml-2">{{ $message->user->name ?? 'N/A' }}</span>
                                </div>
                                <a href="{{ route('admin.messages.show', $message) }}" class="text-xs text-indigo-600 hover:text-indigo-500">Voir →</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
