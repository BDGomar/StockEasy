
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
    
    <!-- Filtre par date -->
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6; margin-bottom: 20px;">
        <h5 style="margin-bottom: 15px; color: #495057;">Filtrer par date</h5>
        <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
            <div style="display: flex; flex-direction: column; min-width: 150px;">
                <label for="bilanStartDate" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Date de début</label>
                <input type="date" id="bilanStartDate" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
            </div>
            <div style="display: flex; flex-direction: column; min-width: 150px;">
                <label for="bilanEndDate" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Date de fin</label>
                <input type="date" id="bilanEndDate" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="window.applyBilanDateFilter()" class="btn btn-info" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                    <i class="fas fa-filter"></i> Filtrer
                </button>
                <button type="button" onclick="window.clearBilanDateFilter()" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                    <i class="fas fa-times"></i> Effacer
                </button>
            </div>
        </div>
    </div>

    @if($bilans->isEmpty())
        <div class="alert alert-info" role="alert">
            Aucun encaissement disponible.
        </div>
    @else
        <!-- Boutons d'export -->
        <div class="mb-4" style="display: flex; gap: 15px; justify-content: center; align-items: center; flex-wrap: wrap;">
            <button onclick="window.printBilansTable()" class="btn btn-info" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">
                <i class="fas fa-print"></i> Imprimer
            </button>
            <button onclick="window.exportBilansToPDF()" class="btn btn-danger" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">
                <i class="fas fa-file-pdf"></i> Exporter PDF
            </button>
            <button onclick="window.exportBilansToExcel()" class="btn btn-success" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">
                <i class="fas fa-file-excel"></i> Exporter Excel
            </button>
        </div>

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
                        <tr class="bilan-row" data-bilan-id="{{ $bilan->id }}" style="cursor: pointer;">
                            <td>{{ \Carbon\Carbon::parse($bilan->date)->format('d/m/Y') }}</td>
                            <td>{{ number_format($bilan->montant, 2, ',', ' ') }} F</td>
                            <td>{{ $bilan->user_name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>
    @endif

    <!-- Bouton pour créer un nouveau bilan -->
    @php
        // Utiliser l'heure locale du système (fonctionne avec le fuseau horaire de Windows)
        $currentHour = (int) date('G'); // 'G' retourne l'heure 0-23 sans zéro initial, selon le fuseau horaire du serveur PHP
    @endphp
    @if($currentHour >= 9) <!-- Affiche le bouton uniquement à partir de 16h -->
        <div class="mt-6 text-center">
            <form action="{{ route('bilans.create') }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow-md hover:bg-blue-700 transition duration-300" style="background-color: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; font-weight: 500; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    Nouveau bilan
                </button>
            </form>
        </div>
    @else
        <p class="mt-6 text-center text-gray-600">Le bouton pour créer un nouveau bilan sera disponible à partir de 16h.</p>
    @endif
</div>

<style>
.bilan-row:hover {
    background-color: #f0f0f0 !important;
    transition: background-color 0.2s;
}
</style>
