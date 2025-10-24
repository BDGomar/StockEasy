<style>
    #table{
        text-align: center;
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
    <h1 class="mb-4">Liste des Factures</h1>
    
    <!-- Boutons en haut -->
    <div class="mb-4" style="display: flex; gap: 15px; justify-content: center; align-items: center; flex-wrap: wrap;">
        <button class="btn btn-primary no-print" onclick="goBack()" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">Retour</button>
        <button onclick="window.printInvoicesTable()" class="btn btn-success no-print" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">Imprimer le tableau</button>
    </div>

    <!-- Filtres -->
    <div class="mb-4" style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6;">
        <h5 style="margin-bottom: 15px; color: #495057;">Anciennes factures</h5>
        <form id="filterForm" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
            <div style="display: flex; flex-direction: column; min-width: 150px;">
                <label for="clientFilter" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Client</label>
                <input type="text" id="clientFilter" class="form-control" placeholder="Rechercher un client..." style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
            </div>
            <div style="display: flex; flex-direction: column; min-width: 150px;">
                <label for="startDate" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Date de début</label>
                <input type="date" id="startDate" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
            </div>
            <div style="display: flex; flex-direction: column; min-width: 150px;">
                <label for="endDate" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Date de fin</label>
                <input type="date" id="endDate" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="if(typeof window.applyFilters === 'function') window.applyFilters();" class="btn btn-info" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                    <i class="fas fa-filter"></i> Filtrer
                </button>
                <button type="button" onclick="if(typeof window.clearFilters === 'function') window.clearFilters();" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                    <i class="fas fa-times"></i> Effacer
                </button>
            </div>
        </form>
    </div>

    @if($invoices->isEmpty())
        <div class="alert alert-info" role="alert">
            Aucune facture disponible.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover" id="table">
                <thead class="thead-dark">
                    <tr>
                        <th>Produit</th>
                        <th>Client</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Total</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr onclick="window.location.href='{{ route('invoices.show', $invoice->id) }}'" style="cursor: pointer;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor=''">
                            <td>{{ $invoice->product_name }}</td>
                            <td>{{ $invoice->client }}</td>
                            <td>{{ $invoice->quantity }}</td>
                            <td>{{ number_format($invoice->price, 2, ',', ' ') }} fcfa</td>
                            <td>{{ number_format($invoice->total, 2, ',', ' ') }} fcfa</td>
                            <td>{{ $invoice->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<script>
    function goBack() {
        window.history.back();
    }

    // Filtrage en temps réel pour le champ client
    document.addEventListener('DOMContentLoaded', function() {
        const clientFilter = document.getElementById('clientFilter');
        if (clientFilter) {
            clientFilter.addEventListener('input', function() {
                if (typeof window.applyFilters === 'function') {
                    window.applyFilters();
                }
            });
        }
    });
</script>
