

<style>
    .debtors-container {
        background-color: white;
        border: 1px solid #ccc;
        padding: 20px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
        margin: 20px 0 20px 20px; /* Ajouter une marge gauche de 20px */
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        font-size: 10pt;
        min-width: 100%;
        width: 100%;
        max-width: none;
        overflow-x: auto;
        overflow-y: visible; /* Permettre le scroll vertical */
        position: relative;
        z-index: 1;
        box-sizing: border-box;
        height: auto; /* Hauteur automatique */
        max-height: none; /* Pas de hauteur maximale */
    }
        
        .header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ccc;
        }
        
        .title {
            font-weight: bold;
            font-size: 12pt;
            margin-bottom: 5px;
            color: #000080;
            white-space: nowrap;
            overflow: visible;
        }
        
        .client-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .info-section {
            background-color: #f8f8f8;
            padding: 8px;
            border: 1px solid #e0e0e0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            min-width: 800px;
        }
        
        th, td {
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
            white-space: nowrap;
            overflow: visible;
        }

        /* Appliquer des bordures verticales visibles à toutes les cellules
           des colonnes "Sommes non proposées" (6) et "Montant facture" (7) */
        table.debtors-proposition thead th:nth-child(6),
        table.debtors-proposition thead th:nth-child(7),
        table.debtors-proposition tbody td:nth-child(6),
        table.debtors-proposition tbody td:nth-child(7) {
            border-left: 3px solid #000 !important;
            border-right: 3px solid #000 !important;
            margin-left: 2px !important;
            margin-right: 2px !important;
        }
        
        .col-non-proposees, .col-proposees {
            border-left: 3px solid #000 !important;
            border-right: 3px solid #000 !important;
            margin-left: 2px !important;
            margin-right: 2px !important;
        }
        
        th {
            background-color: #e8e8e8;
            font-weight: bold;
            color: #000080;
            border-bottom: 1px solid #ccc;
        }
        
        .client-group {
            background-color: #f0f0f0;
        }
        
        .client-name {
            font-weight: bold;
            background-color: #e0e0e0;
            color: #000080;
        }
        
        .total-row {
            font-weight: bold;
            background-color: #f8f8f8;
        }
        
        .total-association {
            text-align: center;
            font-weight: bold;
        }
        
        /* Styles spécifiques pour les cellules vides des colonnes de montant */
        table.debtors-proposition tbody td:nth-child(6):empty,
        table.debtors-proposition tbody td:nth-child(7):empty {
            border-left: 3px solid #000 !important;
            border-right: 3px solid #000 !important;
            margin-left: 2px !important;
            margin-right: 2px !important;
            min-height: 20px;
        }
        
        .row-highlight:hover {
            background-color: #e6f3ff;
        }
        
        .col-date { width: 120px; min-width: 120px; }
        .col-piece { width: 80px; min-width: 80px; }
        .col-mode { width: 150px; min-width: 150px; }
        .col-devise { width: 80px; min-width: 80px; }
        .col-ass { width: 60px; min-width: 60px; }
        .col-non-proposees { width: 140px; min-width: 140px; }
        .col-proposees { width: 140px; min-width: 140px; }
        
        .footer {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 9pt;
            color: #666;
            white-space: nowrap;
            overflow: visible;
        }
        
        .section-divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 5px 0;
        }
        
        .facture-info {
            font-style: italic;
            color: #666;
        }
        
        .montant {
            text-align: right;
            padding-right: 10px;
            border-left: 3px solid #000 !important;
            border-right: 3px solid #000 !important;
            margin-left: 2px !important;
            margin-right: 2px !important;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8pt;
            font-weight: bold;
            border-radius: 3px;
        }
        
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .text-success {
            color: #28a745 !important;
        }
        
        .text-danger {
            color: #dc3545 !important;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        .invoice-item {
            border-left: 2px solid #dc3545;
            padding-left: 8px;
            margin-bottom: 4px;
            font-size: 9pt;
        }
        
        .d-print-none {
            display: none;
        }
        
        /* Styles pour les boutons d'action */
        .action-buttons-wrapper {
            margin: 0 20px 10px 20px;
            position: relative;
            z-index: 5;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .action-buttons .btn {
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            pointer-events: auto !important;
        }
        
        .action-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .action-buttons .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .action-buttons .btn-primary:hover {
            background-color: #0056b3;
        }
        
        .action-buttons .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .action-buttons .btn-success:hover {
            background-color: #1e7e34;
        }
        
        @media print {
            .d-print-none {
                display: none !important;
            }
            .action-buttons {
                display: none !important;
            }
        }
        
        /* Styles pour éviter les débordements */
        .debtors-container * {
            box-sizing: border-box;
            word-wrap: break-word;
            word-break: break-word;
        }
        
        /* Styles pour s'assurer que le scroll fonctionne */
        .debtors-container {
            /* S'assurer que le contenu ne bloque pas le scroll */
            pointer-events: auto;
            touch-action: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .debtors-container table {
            /* S'assurer que les tableaux ne bloquent pas le scroll */
            pointer-events: auto;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .debtors-container {
                padding: 10px;
                margin: 10px 0 10px 15px; /* Marge gauche réduite sur mobile */
                min-width: 100%;
                width: 100%;
            }
            
            .client-info {
                flex-direction: column;
                align-items: flex-start;
            }
            
            table {
                font-size: 9pt;
                min-width: 600px; /* Largeur minimale pour le tableau */
            }
            
            th, td {
                padding: 4px 6px;
            }
        }
        
        /* Styles pour éviter le chevauchement avec la sidebar */
        @media (max-width: 1200px) {
            .debtors-container {
                margin-left: 15px; /* Marge gauche réduite mais maintenue */
                margin-right: 0;
            }
        }
        
        @media (max-width: 1000px) {
            .debtors-container {
                margin-left: 10px; /* Marge gauche encore plus réduite */
                margin-right: 0;
                padding: 15px;
            }
        }
    </style>

    <div class="action-buttons-wrapper">
        <div class="action-buttons" style="margin-bottom: 20px; text-align: center; padding: 15px; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px;">
            <button id="printDebtorsBtn" type="button" class="btn btn-primary" style="margin-right: 15px; padding: 10px 20px; font-size: 14px; pointer-events: auto !important; z-index: 1000 !important; position: relative;" onclick="console.log('Clic sur printDebtorsBtn'); if (typeof window.printDebtorsTable === 'function') { window.printDebtorsTable(); } else { console.error('printDebtorsTable non disponible'); window.print(); }">
                <i class="fas fa-print"></i> Imprimer
            </button>
            <button id="exportDebtorsBtn" type="button" class="btn btn-success" style="padding: 10px 20px; font-size: 14px; pointer-events: auto !important; z-index: 1000 !important; position: relative;" onclick="console.log('Clic sur exportDebtorsBtn'); if (typeof window.exportDebtorsToExcel === 'function') { window.exportDebtorsToExcel(); } else { console.error('exportDebtorsToExcel non disponible'); alert('Fonction d\'export indisponible.'); }">
                <i class="fas fa-file-excel"></i> Exporter Excel
            </button>
        </div>
    </div>

    <div class="debtors-container">
        <div class="header">
            <div class="title">Mecanic phone</div>
            <div>Proposition de paiement</div>
        </div>
        
        <div class="info-section">
            <div class="client-info">
                <div>
                    <div>Clients</div>
                    <div>N° Siret</div>
                    <div>NAF (APE)</div>
                    <div>N° Identifiant</div>
                    <div>Période du au</div>
                    <div>Tenue de compte : FCFA</div>
                </div>
                <div>
                    <div>© EasyStock by DigitGroup</div>
                    <div>Date de tirage {{ now()->format('d/m/y') }} à {{ now()->format('H:i:s') }}</div>
                    <div>Page : 1</div>
                </div>
            </div>
        </div>
        
                    @if($debtors->count() > 0)
            <table class="debtors-proposition" id="debtorsTable">
                                <thead>
                                    <tr>
                        <th class="col-date">Date / Facture</th>
                        <th class="col-piece">N° pièce</th>
                        <th class="col-mode">Mode de règlement</th>
                        <th class="col-devise">Devise</th>
                        <th class="col-ass">Ass</th>
                        <th class="col-non-proposees" style="border: #000 1px solid;">Sommes non proposées</th>
                        <th class="col-proposees" style="border: #000 1px solid;">Montant facture</th>
                                    </tr>
                                </thead>
                                <tbody>
                    @php $associationIndex = 0; @endphp
                                    @foreach($debtors as $clientName => $invoices)
                                        @php
                                            $totalInvoiced = $invoices->sum('total');
                                            $totalPaid = $invoices->sum('amount_paid');
                                            $totalDue = $invoices->sum('remaining_amount');
                                            $phone = $invoices->first()->phone ?? 'N/A';
                                            $invoiceCount = $invoices->count();
                                            $unpaidInvoices = $invoices->where('remaining_amount', '>', 0);
                                        @endphp
                        
                        <!-- Nom du client -->
                        <tr class="client-group">
                            <td class="client-name">{{ $clientName }}</td>
                            <td></td>
                            <td>{{ $clientName }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        
                                                    @if($unpaidInvoices->count() > 0)
                            @foreach($unpaidInvoices as $index => $invoice)
                                @php $associationIndex++; @endphp
                                <tr class="row-highlight">
                                    <td>{{ $invoice->created_at->format('d/m/y') }}<br><span class="facture-info">Facture: #{{ $invoice->id }}</span></td>
                                    <td>{{ $invoice->id }}</td>
                                    <td>Espèces</td>
                                    <td>FCFA</td>
                                    <td class="total-association">{{ $associationIndex }}</td>
                                    <td></td>
                                    <td class="montant">{{ number_format($invoice->remaining_amount, 0, ',', ' ') }}</td>
                                </tr>
                                <tr class="total-row">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="total-association">Total association {{ $associationIndex }}</td>
                                    <td></td>
                                    <td class="montant">{{ number_format($invoice->remaining_amount, 0, ',', ' ') }}</td>
                                </tr>
                                                        @endforeach
                                                    @else
                            <tr class="row-highlight">
                                <td colspan="7" style="text-align: center; color: #28a745; font-style: italic;">Toutes les factures sont payées</td>
                            </tr>
                                                    @endif
                        
                        <tr class="total-row">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td colspan="3">Total tiers {{ $clientName }}</td>
                            <td class="montant">{{ number_format($totalDue, 0, ',', ' ') }}</td>
                                        </tr>
                        
                        <tr><td colspan="7" class="section-divider"></td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                    @else
            <div style="text-align: center; padding: 50px; font-size: 16px; color: #666; white-space: nowrap; overflow: visible;">
                            <i class="fas fa-info-circle"></i>
                            Aucun débiteur trouvé. Toutes les factures sont payées !
                        </div>
                    @endif
        
        <div class="footer">
            Document généré par EasyStock by DigitGroup
        </div>
    </div>


<!-- Modal pour afficher les factures d'un client -->
<div class="modal fade" id="clientInvoicesModal" tabindex="-1" role="dialog" style="display: none !important; pointer-events: none !important;">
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
    
    // Vérifier que les fonctions sont disponibles après chargement
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Vue debtors chargée');
        console.log('printDebtorsTable disponible:', typeof window.printDebtorsTable === 'function');
        console.log('exportDebtorsToExcel disponible:', typeof window.exportDebtorsToExcel === 'function');
        
        // Vérifier que les boutons existent
        const printBtn = document.getElementById('printDebtorsBtn');
        const exportBtn = document.getElementById('exportDebtorsBtn');
        console.log('Bouton print trouvé:', !!printBtn);
        console.log('Bouton export trouvé:', !!exportBtn);
        
        if (printBtn) {
            console.log('onclick du bouton print:', printBtn.getAttribute('onclick'));
        }
        if (exportBtn) {
            console.log('onclick du bouton export:', exportBtn.getAttribute('onclick'));
        }
    });
    
    // Vérifier aussi après un court délai au cas où le contenu serait chargé dynamiquement
    setTimeout(function() {
        const printBtn = document.getElementById('printDebtorsBtn');
        const exportBtn = document.getElementById('exportDebtorsBtn');
        if (printBtn && exportBtn) {
            console.log('✅ Boutons vérifiés après délai - onclick présents:', {
                print: !!printBtn.getAttribute('onclick'),
                export: !!exportBtn.getAttribute('onclick')
            });
        }
    }, 500);
</script>
