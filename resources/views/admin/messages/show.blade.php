<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.messages.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
            <h2 class="text-xl font-semibold text-gray-800">{{ $message->subject }}</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Expéditeur -->
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                <div>
                    <div class="text-sm text-gray-500">De</div>
                    <div class="font-medium text-gray-900">{{ $message->user->name ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-500">{{ $message->user->email ?? '' }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Reçu le</div>
                    <div class="text-sm text-gray-700">{{ $message->created_at->format('d/m/Y à H:i') }}</div>
                </div>
            </div>

            <!-- Contenu -->
            <div class="mb-6">
                <div class="text-sm text-gray-500 mb-2">Message</div>
                <div class="text-gray-800 whitespace-pre-wrap bg-gray-50 rounded-lg p-4">{{ $message->body }}</div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <a href="mailto:{{ $message->user->email }}?Subject=Re: {{ $message->subject }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-500">
                    Répondre par email
                </a>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Supprimer ce message ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-500 text-sm">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
