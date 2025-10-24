<!-- resources/views/bilans/index.blade.php -->

<div>
    <h2>Bilan des encaissements</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <ul>
        @foreach($bilans as $bilan)
            <li>Date : {{ $bilan->date->format('d/m/Y') }} - Montant : {{ number_format($bilan->montant, 2) }} € - Utilisateur : {{ $bilan->user_name }}</li>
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
