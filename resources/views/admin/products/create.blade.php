<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
            <h2 class="text-xl font-semibold text-gray-800">Nouvelle publication</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('admin.products.store') }}">
                @csrf
                <div class="mb-4">
                    <x-input-label for="title" value="Titre du produit / logiciel" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <x-input-label for="category" value="Catégorie" />
                        <select id="category" name="category" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach(['logiciel', 'outil', 'application', 'script', 'plugin', 'autre'] as $cat)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ ucfirst($cat) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="version" value="Version (optionnel)" />
                        <x-text-input id="version" class="block mt-1 w-full" type="text" name="version" :value="old('version')" placeholder="1.0.0" />
                        <x-input-error :messages="$errors->get('version')" class="mt-2" />
                    </div>
                </div>

                <div class="mb-4">
                    <x-input-label for="description" value="Description courte" />
                    <x-text-input id="description" class="block mt-1 w-full" type="text" name="description" :value="old('description')" required placeholder="Résumé affiché sur la page d'accueil" />
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="content" value="Contenu détaillé" />
                    <textarea id="content" name="content" rows="8"
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Description complète du produit, fonctionnalités, etc.">{{ old('content') }}</textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <x-input-label for="download_link" value="Lien de téléchargement (optionnel)" />
                        <x-text-input id="download_link" class="block mt-1 w-full" type="url" name="download_link" :value="old('download_link')" placeholder="https://..." />
                        <x-input-error :messages="$errors->get('download_link')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="demo_link" value="Lien de démo (optionnel)" />
                        <x-text-input id="demo_link" class="block mt-1 w-full" type="url" name="demo_link" :value="old('demo_link')" placeholder="https://..." />
                        <x-input-error :messages="$errors->get('demo_link')" class="mt-2" />
                    </div>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" @checked(old('is_published', true))>
                        <span class="ms-2 text-sm text-gray-700">Publier immédiatement (visible sur la page d'accueil)</span>
                    </label>
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-50 mr-3">Annuler</a>
                    <x-primary-button>Créer la publication</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
