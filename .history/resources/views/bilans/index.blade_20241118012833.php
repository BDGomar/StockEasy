<!-- resources/views/bilans/index.blade.php -->

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6 text-center">Bilan des encaissements</h2>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded mb-4 shadow-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- Message d'erreur -->
    @if(session('error'))
        <div class="bg-red-500 text-white p-4 rounded mb-4 shadow-md">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tableau des bilans -->
    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-gray-700">Date</th>
                    <th class="px-6 py-3 text-left text-gray-700">Montant</th>
                    <th class="px-6 py-3 text-left text-gray-700">Utilisateur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bilans as $bilan)
                    <tr class="border-t hover:bg-gray-100">
                        <td class="px-6 py-3">{{ \Carbon\Carbon::parse($bilan->date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-3 font-semibold text-gray-800">{{ number_format($bilan->montant, 2) }} €</td>
                        <td class="px-6 py-3">{{ $bilan->user_name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Bouton pour créer un nouveau bilan -->
    @if(now()->hour >= 18) <!-- Affiche le bouton uniquement à partir de 18h -->
        <div class="mt-6 text-center">
            <form action="{{ route('bilans.create') }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow-md hover:bg-blue-700 transition duration-300">
                    Nouveau bilan
                </button>
            </form>
        </div>
    @else
        <p class="mt-6 text-center text-gray-600">Le bouton pour créer un nouveau bilan sera disponible à partir de 18h.</p>
    @endif
</div>
