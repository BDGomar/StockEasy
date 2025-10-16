<!-- resources/views/bilans/index.blade.php -->

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Bilan des encaissements</h2>

    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500 text-white p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($bilans as $bilan)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($bilan->date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($bilan->montant, 2) }} €</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $bilan->user_name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Bouton pour créer un nouveau bilan -->
    @if(now()->hour >= 18) <!-- Affiche le bouton uniquement à partir de 18h -->
        <div class="mt-4">
            <form action="{{ route('bilans.create') }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-300">
                    Nouveau bilan
                </button>
            </form>
        </div>
    @else
        <p class="mt-4 text-gray-600">Le bouton pour créer un nouveau bilan sera disponible à partir de 18h.</p>
    @endif
</div>
