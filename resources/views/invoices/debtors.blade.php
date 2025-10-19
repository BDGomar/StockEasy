
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Proposition de paiement
                    </h3>
                    <div class="card-tools d-print-none">
                        <button onclick="printDebtorsTable()" class="btn btn-primary btn-sm">
                            <i class="fas fa-print"></i> Imprimer
                        </button>
                        <button onclick="exportDebtorsToExcel()" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($debtors->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="debtorsTable">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Liste des factures</th>
                                        <th>Nbr factures</th>
                                        <th>Total facturé</th>
                                        <th>Total versé</th>
                                        <th>Total dû</th>
                                        <th>Statut</th>
                                        <th class="d-print-none">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($debtors as $clientName => $invoices)
                                        @php
                                            $totalInvoiced = $invoices->sum('total');
                                            $totalPaid = $invoices->sum('amount_paid');
                                            $totalDue = $invoices->sum('remaining_amount');
                                            $phone = $invoices->first()->phone ?? 'N/A';
                                            $invoiceCount = $invoices->count();
                                            $unpaidInvoices = $invoices->where('remaining_amount', '>', 0);
                                        @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $clientName }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $phone }}</small>
                                            </td>
                                            <td>
                                                <div class="invoice-list">
                                                    @if($unpaidInvoices->count() > 0)
                                                        @foreach($unpaidInvoices as $invoice)
                                                            <div class="invoice-item mb-1 p-1 border-left-3" style="border-left: 2px solid #dc3545; padding-left: 8px;">
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <div>
                                                                        <strong>#{{ $invoice->id }}</strong>
                                                                        <small class="text-muted d-block">{{ $invoice->created_at->format('d/m/Y') }}</small>
                                                                    </div>
                                                                    <div class="text-right">
                                                                        <small class="text-success d-block">{{ number_format($invoice->amount_paid, 0, ',', ' ') }} F</small>
                                                                        <small class="text-danger font-weight-bold d-block">{{ number_format($invoice->remaining_amount, 0, ',', ' ') }} F</small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <span class="text-success small">Toutes payées</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info">{{ $invoiceCount }}</span>
                                                <br>
                                                <small class="text-muted">{{ $unpaidInvoices->count() }} impayées</small>
                                            </td>
                                            <td class="text-right">
                                                <strong>{{ number_format($totalInvoiced, 2, ',', ' ') }} FCFA</strong>
                                            </td>
                                            <td class="text-right">
                                                <span class="text-success">{{ number_format($totalPaid, 2, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td class="text-right">
                                                <span class="text-danger font-weight-bold">{{ number_format($totalDue, 2, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td class="text-center">
                                                @if($totalDue <= 0)
                                                    <span class="badge badge-success">Payé</span>
                                                @elseif($totalPaid > 0)
                                                    <span class="badge badge-warning">Partiel</span>
                                                @else
                                                    <span class="badge badge-danger">Impayé</span>
                                                @endif
                                            </td>
                                            <td class="text-center d-print-none">
                                                <button class="btn btn-info btn-sm" onclick="showClientInvoices('{{ $clientName }}')">
                                                    <i class="fas fa-eye"></i> Détails
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <th colspan="3">TOTAL GÉNÉRAL</th>
                                        <th class="text-right">{{ number_format($debtors->flatten()->sum('total'), 2, ',', ' ') }} FCFA</th>
                                        <th class="text-right">{{ number_format($debtors->flatten()->sum('amount_paid'), 2, ',', ' ') }} FCFA</th>
                                        <th class="text-right text-danger">{{ number_format($debtors->flatten()->sum('remaining_amount'), 2, ',', ' ') }} FCFA</th>
                                        <th class="d-print-none"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i>
                            Aucun débiteur trouvé. Toutes les factures sont payées !
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour afficher les factures d'un client -->
<div class="modal fade" id="clientInvoicesModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Factures du client</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="clientInvoicesContent">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>


@push('styles')
<style>
    .table th {
        background-color: #f8f9fa;
        font-weight: bold;
        vertical-align: top;
    }
    
    .table td {
        vertical-align: top;
    }
    
    .badge {
        font-size: 0.8em;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
    
    .text-success {
        color: #28a745 !important;
    }
    
    .text-warning {
        color: #ffc107 !important;
    }
    
    .invoice-list {
        max-height: 200px;
        overflow-y: auto;
    }
    
    .invoice-item {
        border-left: 2px solid #dc3545;
        padding-left: 8px;
        margin-bottom: 4px;
        font-size: 0.9em;
    }
    
    .invoice-item:hover {
        background-color: #f8f9fa;
    }
    
    .invoice-item .text-success,
    .invoice-item .text-danger {
        font-size: 0.8em;
    }
    
    .table-responsive {
        max-height: 80vh;
        overflow-y: auto;
    }
    
    @media print {
        .card-tools, .btn, .modal, .d-print-none {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        .invoice-list {
            max-height: none;
            overflow: visible;
        }
        
        .invoice-item {
            page-break-inside: avoid;
            border: 1px solid #ddd !important;
            margin-bottom: 2px !important;
            padding: 4px !important;
            font-size: 0.8em !important;
        }
        
        .table {
            font-size: 0.9em;
        }
        
        .badge {
            font-size: 0.7em;
        }
        
        .text-success, .text-danger {
            font-size: 0.8em !important;
        }
        
        /* Forcer le masquage des éléments non imprimables */
        .card-tools, .card-tools *, .btn, .btn * {
            display: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function showClientInvoices(clientName) {
        // Ici vous pouvez implémenter la logique pour charger les factures du client
        // Pour l'instant, on affiche juste le nom du client
        document.getElementById('clientInvoicesContent').innerHTML = 
            '<p>Factures de <strong>' + clientName + '</strong></p>' +
            '<p>Fonctionnalité à implémenter...</p>';
        
        $('#clientInvoicesModal').modal('show');
    }
    
    // Les fonctions d'impression et d'export Excel sont maintenant dans dashboard-common.js
    // printDebtorsTable() et exportDebtorsToExcel() sont disponibles globalement
    
    // Initialiser DataTables si nécessaire
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#debtorsTable').DataTable({
                "pageLength": 25,
                "order": [[5, "desc"]], // Trier par total dû
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
                }
            });
        }
    });
</script>
@endpush
