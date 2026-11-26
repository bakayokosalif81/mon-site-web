<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Me contacter</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Formulaire -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Envoyez-moi un message</h3>

                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="mb-4">
                            <x-input-label for="subject" value="Sujet" />
                            <x-text-input id="subject" class="block mt-1 w-full" type="text" name="subject" :value="old('subject')" required autofocus />
                            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="body" value="Message" />
                            <textarea id="body" name="body" rows="6" required
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Décrivez votre demande...">{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>Envoyer le message</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Infos -->
            <div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Informations</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        Une question sur un produit, une demande de collaboration ou un support technique ?
                    </p>
                    <p class="text-sm text-gray-600 mb-4">
                        Créez un message et je vous répondrai dans les plus brefs délais.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-xs text-gray-500">Votre profil : {{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique des messages -->
        @if($messages->isNotEmpty())
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Mes messages envoyés</h3>
                <div class="space-y-3">
                    @foreach($messages as $message)
                        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 {{ $message->is_read ? 'border-green-400' : 'border-indigo-400' }}">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-medium text-gray-900">{{ $message->subject }}</span>
                                <span class="text-xs text-gray-400">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ Str::limit($message->body, 150) }}</p>
                            <span class="inline-block mt-2 text-xs {{ $message->is_read ? 'text-green-600' : 'text-indigo-600' }}">
                                {{ $message->is_read ? '✓ Lu' : 'Non lu' }}
                            </span>
                        </div>
                    @endforeach
                </div>
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
