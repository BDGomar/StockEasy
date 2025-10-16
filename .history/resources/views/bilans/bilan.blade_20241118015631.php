@extends('layouts.app')

<style>
    #table {
        text-align: center;
        width: 100%;
        border-collapse: collapse;
    }

    #table th, #table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: center;
    }

    #table th {
        background-color: #007BFF;
        color: white;
        font-weight: bold;
    }

    #table td {
        background-color: #f9f9f9;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 20px auto;
        padding: 20px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .button-group {
        margin-top: 20px;
        text-align: center;
    }

    .btn {
        margin: 10px;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 18px;
    }

    #buton {
        background-color: rgb(13, 100, 231);
        color: white;
    }

    #return-button {
        background-color: #007BFF;
        color: white;
    }

    /* Styles pour l'impression */
    @media print {
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #333;
        }

        .container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        #table {
            border-collapse: collapse;
            width: 100%;
        }

        #table th, #table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        #table th {
            background-color: #007BFF;
            color: white;
        }

        #table td {
            background-color: #f9f9f9;
        }

        .no-print {
            display: none !important;
        }

        .btn {
            display: none;
        }

        .table-responsive {
            overflow-x: initial;
        }

        /* Positionnement du bouton d'impression */
        #buton {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: rgb(65, 203, 65) !important;
        }

        /* Positionnement du bouton Retour */
        #return-button {
            position: fixed;
            bottom: 20px;
            left: 20px;
        }
    }

</style>

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">Bilan des Encaissements</h1>

    @if($bilans->isEmpty())
        <div class="alert alert-info" role="alert">
            Aucun encaissement disponible.
        </div>
    @else
        <div class="table-responsive">
            <table class="table" id="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bilans as $bilan)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($bilan->date)->format('d/m/Y') }}</td>
                            <td>{{ number_format($bilan->montant, 2, ',', ' ') }} F</td>
                            <td>{{ $bilan->user_name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Boutons (Retour et Imprimer) dans le même div que le tableau -->
            <div class="button-group">
                <a href="javascript:history.back()" class="btn" id="return-button">Retour</a>
                <button onclick="window.print()" class="btn" id="buton">Imprimer le Bilan</button>
            </div>
        </div>
    @endif

    <!-- Bouton pour créer un nouveau bilan -->
    @if(now()->hour >= 18)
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

<script>
    // Fonction pour imprimer
    function printPage() {
        window.print();
    }
</script>

@endsection
