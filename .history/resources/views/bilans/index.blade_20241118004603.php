<x-app-layout class="haut">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bilan des encaissements') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="mb-4">Liste des bilans précédents</h3>
                    <!-- Liste des bilans -->
                    <ul>
                        @foreach($bilans as $bilan)
                            <li>Date : {{ $bilan->date }} - Montant : {{ number_format($bilan->montant, 2) }} € - Utilisateur : {{ $bilan->user_name }}</li>
                        @endforeach
                    </ul>

                    <!-- Bouton pour créer un nouveau bilan -->
                    <form action="{{ route('bilans.create') }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Nouveau bilan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
