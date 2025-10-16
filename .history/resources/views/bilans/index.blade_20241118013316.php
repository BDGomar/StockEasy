
<style>
    #table {
        text-align: center;
    }

    #buton {
        margin-top: 50px;
        height: 50px;
        width: 150px;
        border-radius: 10px;
        background-color: rgb(13, 100, 231);
        font-weight: bold;
        font-size: 20px;
        color: #ffff;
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

    /* public/css/print.css */
    @media print {
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f4f4f4;
            color: #333;
        }

        .table td {
            background-color: #fff;
        }

        .no-print {
            display: none !important;
        }
    }

</style>

<div class="container">
    <h1 class="mb-4 text-center">Bilan des Encaissements</h1>

    @if($bilans->isEmpty())
        <div class="alert alert-info" role="alert">
            Aucun encaissement disponible.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover" id="table">
                <thead class="thead-dark">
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
            <div class="mt-4 text-center">
                <button onclick="printTable()" class="btn btn-success no-print">Imprimer le bilan</button>
            </div>
        </div>
    @endif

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


<script>
    function printTable() {
        var printContents = document.getElementById('table').outerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
