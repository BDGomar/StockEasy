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

    <div class="bg-white shadow-md rounded-lg p-4">
        <ul class="space-y-2">
            @foreach($bilans as $bilan)
                <li class="flex justify-between items-center p-2 border-b">
                    <span class="font-medium">Date : {{ \Carbon\Carbon::parse($bilan->date)->format('d/m/Y') }}</span>
                    <span>Montant : <strong>{{ number_format($bilan->montant, 2) }} €</strong></span>
                    <span>Utilisateur : {{ $bilan->user_name }}</span>
                </li>
            @endforeach
        </ul>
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
