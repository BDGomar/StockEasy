<!-- resources/views/invoices/show.blade.php -->
<style>
    /* public/css/print.css */
    @media print {
        @page {
            size: A5 portrait;
            margin: 5mm;
        }
        
        /* Masquer l'en-tête et pied de page du navigateur */
        @page {
            margin-top: 0;
            margin-bottom: 0;
        }
        
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0;
            padding: 0;
            max-width: none;
        }

        .invoice-details {
            margin-bottom: 10px;
        }

        .btn-primary, .btn-back {
            display: none;
        }
        .no-print {
            display: none !important;
        }
        
        /* Masquer les éléments du navigateur */
        html, body {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        /* Forcer l'impression sans en-tête */
        @page {
            @top-center { content: ""; }
            @bottom-center { content: ""; }
            @top-left { content: ""; }
            @top-right { content: ""; }
            @bottom-left { content: ""; }
            @bottom-right { content: ""; }
        }
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 148mm; /* Format A5 (148mm) */
        max-width: 148mm;
        margin: 5px auto;
        padding: 8px;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        min-height: 210mm; /* Hauteur A5 */
    }

    h1, h2 {
        text-align: center;
    }

    h1 {
        font-size: 1.2em;
        margin-bottom: 6px;
    }

    h2 {
        font-size: 1em;
        margin-bottom: 6px;
    }

    .invoice-details p {
        font-size: 0.9em;
        margin: 5px 0;
    }

    .invoice-details p strong {
        display: inline-block;
        width: 50%;
    }

    .btn-primary, .btn-back {
        display: block;
        width: 100%;
        padding: 8px 0;
        border: none;
        border-radius: 4px;
        color: white;
        background-color: #007bff;
        text-decoration: none;
        cursor: pointer;
        font-size: 12px;
        margin: 10px 0;
        text-align: center;
    }

    .btn-primary:hover, .btn-back:hover {
        background-color: #0056b3;
    }

   
    #dig{
        color: rgb(239, 9, 9);
        font-size: 90px;
        margin-top: 30px;
    }
    #logo{
        color: #000;
    }
    #h4{
        text-align: center;
    }
    #cont{
        margin-top: -80px;
    }
    .invoice-header img {
            max-width: 270px;
            height: 190px;
            width: 270px;
            margin-top: -80px;
            margin-left: 0px;
        }

    /* Styles pour la table des produits */
    .products-table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
        font-size: 0.85em;
        border: 1px solid #000;
        table-layout: fixed;
    }

    .products-table th,
    .products-table td {
        border: 1px solid #000;
        padding: 6px 4px;
        text-align: left;
        height: 20px;
    }
    
    .products-table tbody tr:last-child td {
        height: auto;
        min-height: 20px;
    }
    
    .spacer-row td {
        height: auto;
        min-height: 20px;
        border-bottom: 1px solid #000;
    }

    .products-table th {
        background-color: #f0f0f0;
        font-weight: bold;
        text-align: center;
    }

    .products-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .products-table tfoot {
        background-color: #e9ecef;
        font-weight: bold;
    }

    .products-table .text-center {
        text-align: center;
    }

    .products-table .text-right {
        text-align: right;
    }

    .text-success {
        color: #28a745 !important;
        font-weight: bold;
    }

    .text-danger {
        color: #dc3545 !important;
        font-weight: bold;
    }

</style>

<div class="container" style='margin-top: 20px;'>

    <!-- Titre principal -->
    <h1 style="text-align: center; font-size: 1.3em; margin: 10px 0;">BORDEREAU DE LIVRAISON N° {{ str_pad($invoice->id, 7, '0', STR_PAD_LEFT) }}</h1>

    <!-- Informations client et vendeur -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin: 10px 0; margin-bottom: 10px;">
        <div>
            <p style="margin: 3px 0; font-size: 0.85em;"><strong>Client:</strong> {{ $invoice->client }}</p>
            <p style="margin: 3px 0; font-size: 0.85em;"><strong>Vendeur:</strong> DG</p>
        </div>
        <div style="text-align: right;">
            <p style="margin: 0; font-size: 0.9em;">Ouaga, le {{ $invoice->created_at->format('d/m/y') }}</p>
            <p style="margin: 0; font-size: 0.9em;">{{ $invoice->created_at->format('H:i:s') }}</p>
        </div>
    </div>
        
        <!-- Tableau des produits -->
        <table class="products-table">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">N°</th>
                    <th style="width: 45%;">Désignation</th>
                    <th style="width: 15%; text-align: right;">Qté</th>
                    <th style="width: 16%; text-align: right;">Px unitaire</th>
                    <th style="width: 16%; text-align: right;">Montant</th>
                </tr>
            </thead>
            <tbody>
                @if($invoice->invoiceProducts->count() > 0)
                    <!-- Facture multi-produits avec invoice_products -->
                    @foreach($invoice->invoiceProducts as $index => $invoiceProduct)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td>{{ $invoiceProduct->product_name }}</td>
                            <td style="text-align: right;">{{ $invoiceProduct->quantity }}</td>
                            <td style="text-align: right;">{{ number_format($invoiceProduct->sale_price, 0, ',', ' ') }}</td>
                            <td style="text-align: right;">{{ number_format($invoiceProduct->total, 0, ',', ' ') }} F</td>
                        </tr>
                    @endforeach
                    
                @elseif(is_array($invoice->products) && count($invoice->products) > 0)
                    <!-- Facture multi-produits avec products_data -->
                    @foreach($invoice->products as $index => $product)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td>{{ $product['product']['name'] ?? $product['product_name'] ?? 'N/A' }}</td>
                            <td style="text-align: right;">{{ $product['quantity'] }}</td>
                            <td style="text-align: right;">{{ number_format($product['sale_price'], 0, ',', ' ') }}</td>
                            <td style="text-align: right;">{{ number_format($product['total'], 0, ',', ' ') }} F</td>
                        </tr>
                    @endforeach
                    
                @else
                    <!-- Facture simple (ancien format) -->
                    <tr>
                        <td style="text-align: center;">1</td>
                        <td>{{ $invoice->product_name }}</td>
                        <td style="text-align: right;">{{ $invoice->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($invoice->price, 0, ',', ' ') }}</td>
                        <td style="text-align: right;">{{ number_format($invoice->total, 0, ',', ' ') }} F</td>
                    </tr>
                    
                @endif
                
                <!-- Ligne qui s'étend pour remplir l'espace restant -->
                <tr class="spacer-row">
                    <td style="text-align: center;">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td style="text-align: right;">&nbsp;</td>
                    <td style="text-align: right;">&nbsp;</td>
                    <td style="text-align: right;">&nbsp;</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Section footer comme dans le bordereau -->
        <div style="margin-top: 15px;">
            <!-- Section gauche avec BOUTIQUE -->
            <div style="float: left; width: 50%;">
                <p style="font-weight: bold; margin: 0; font-size: 0.9em;">BOUTIQUE</p>
                <p style="margin: 3px 0; font-size: 0.8em;">Arrêtée la présente facture à la somme de:</p>
                <p style="margin: 3px 0; font-size: 0.8em; font-weight: bold;">{{ numberToWords($invoice->total) }} francs CFA</p>
            </div>
            
            <!-- Section droite avec le tableau de totaux -->
            <div style="float: right; width: 40%;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.8em;" border="1">
                    <tr>
                        <td style="text-align: left; padding: 2px;"><strong>TOTAL</strong></td>
                        <td style="text-align: right; padding: 2px;"><strong>{{ number_format($invoice->total, 0, ',', ' ') }} F</strong></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; padding: 2px;">Avance</td>
                        <td style="text-align: right; padding: 2px;">{{ number_format($invoice->amount_paid ?? 0, 0, ',', ' ') }} F</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; padding: 2px;"><strong>RESTE A PAYER</strong></td>
                        <td style="text-align: right; padding: 2px;"><strong>{{ number_format($invoice->remaining_amount ?? $invoice->total, 0, ',', ' ') }} F</strong></td>
                    </tr>
                </table>
            </div>
            
            <!-- Clear float -->
            <div style="clear: both;"></div>
        </div>
        
        <!-- Signature -->
        <div style="text-align: center; margin-top: 20px;">
            <p style="margin: 0; font-size: 0.8em;">Le Service Commercial</p>
        </div>

    <button onclick="window.print()" class="btn-primary no-print">Imprimer cette Facture</button>
    <button class="btn-back no-print" onclick="goBack()">Retour</button>
</div>

<script>
    function goBack() {
        window.history.back();
    }
    
    // Calculer la hauteur de la ligne d'espacement pour remplir la page
    function adjustSpacerRow() {
        const container = document.querySelector('.container');
        const table = document.querySelector('.products-table');
        const spacerRow = document.querySelector('.spacer-row');
        
        if (container && table && spacerRow) {
            const containerHeight = container.offsetHeight;
            const tableTop = table.offsetTop;
            const footerHeight = 170; // Estimation de la hauteur du footer
            
            const availableHeight = containerHeight - tableTop - footerHeight;
            const currentTableHeight = table.offsetHeight;
            const spacerHeight = Math.max(20, availableHeight - currentTableHeight + 20);
            
            spacerRow.style.height = spacerHeight + 'px';
        }
    }
    
    // Ajuster au chargement et au redimensionnement
    window.addEventListener('load', adjustSpacerRow);
    window.addEventListener('resize', adjustSpacerRow);
</script>
