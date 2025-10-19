<!-- resources/views/invoices/show.blade.php -->
@extends('layouts.app')
<style>
    /* public/css/print.css */
    @media print {
        @page {
            size: A5 portrait;
            margin: 10mm;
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
        font-family: 'Courier New', Courier, monospace;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 140mm; /* Optimisé pour A5 (148mm) */
        max-width: 140mm;
        margin: 10px auto;
        padding: 15px;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    h1, h2 {
        text-align: center;
    }

    h1 {
        font-size: 1.4em;
        margin-bottom: 8px;
    }

    h2 {
        font-size: 1.1em;
        margin-bottom: 8px;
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
        margin: 8px 0;
        font-size: 0.8em;
    }

    .products-table th,
    .products-table td {
        border: 1px solid #ddd;
        padding: 6px;
        text-align: left;
    }

    .products-table th {
        background-color: #f8f9fa;
        font-weight: bold;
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

@section('content')
<div class="container">
    <h1 id="dig">Digit<span id="logo">Group</span></h1>
    <h2>Facture N°{{ $invoice->id }}</h2>

    <div class="invoice-header" id="cont">
        <img src="{{ asset('images/omar.jpg') }}" alt="Logo de l'entreprise" width="15%">
        <h4 id="h4">Détails de la Facture</h4>
    </div>
    <div class="invoice-details">
        <p><strong>Client:</strong> {{ $invoice->client }}</p>
        @if($invoice->phone)
            <p><strong>Téléphone:</strong> {{ $invoice->phone }}</p>
        @endif
        <hr>
        
        <!-- Affichage en tableau pour tous les types de factures -->
        <h4>Articles vendus :</h4>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="text-center">Quantité</th>
                    <th class="text-right">Prix</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @if($invoice->invoiceProducts->count() > 0)
                    <!-- Facture multi-produits avec invoice_products -->
                    @foreach($invoice->invoiceProducts as $invoiceProduct)
                        <tr>
                            <td>{{ $invoiceProduct->product_name }}</td>
                            <td class="text-center">{{ $invoiceProduct->quantity }}</td>
                            <td class="text-right">{{ number_format($invoiceProduct->sale_price, 2, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($invoiceProduct->total, 2, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                @elseif(is_array($invoice->products) && count($invoice->products) > 0)
                    <!-- Facture multi-produits avec products_data -->
                    @foreach($invoice->products as $product)
                        <tr>
                            <td>{{ $product['product']['name'] ?? $product['product_name'] ?? 'N/A' }}</td>
                            <td class="text-center">{{ $product['quantity'] }}</td>
                            <td class="text-right">{{ number_format($product['sale_price'], 2, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($product['total'], 2, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                @else
                    <!-- Facture simple (ancien format) -->
                    <tr>
                        <td>{{ $invoice->product_name }}</td>
                        <td class="text-center">{{ $invoice->quantity }}</td>
                        <td class="text-right">{{ number_format($invoice->price, 2, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($invoice->total, 2, ',', ' ') }} FCFA</td>
                    </tr>
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>TOTAL GÉNÉRAL :</strong></td>
                    <td class="text-right"><strong>{{ number_format($invoice->total, 2, ',', ' ') }} FCFA</strong></td>
                </tr>
            </tfoot>
        </table>
        
        <hr>
        
        <!-- Informations de paiement -->
        <div class="payment-info" style="margin: 10px 0; padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
            <h4 style="margin-bottom: 8px; color: #333; font-size: 1em;">Informations de Paiement</h4>
            <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.9em;">
                <span><strong>Total de la facture :</strong></span>
                <span><strong>{{ number_format($invoice->total, 2, ',', ' ') }} FCFA</strong></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.9em;">
                <span><strong>Somme versée :</strong></span>
                <span style="color: #28a745;"><strong>{{ number_format($invoice->amount_paid ?? 0, 2, ',', ' ') }} FCFA</strong></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.9em;">
                <span><strong>Reste à payer :</strong></span>
                <span style="color: {{ ($invoice->remaining_amount ?? 0) <= 0 ? '#28a745' : '#dc3545' }}; font-weight: bold;">
                    {{ number_format($invoice->remaining_amount ?? 0, 2, ',', ' ') }} FCFA
                </span>
            </div>
        </div>
        
        <hr>
        <p><strong>Date:</strong> {{ $invoice->created_at->format('d/m/Y H:i:s') }}</p>
        
        <!-- Phrase d'arrêt de facture -->
        <div style="margin-top: 20px; text-align: center; font-size: 1.1em; font-weight: bold;">
            <p>Arrêtée la présente facture à la somme de: <span style="color: #007bff;">{{ numberToWords($invoice->total) }} francs CFA</span></p>
        </div>
    </div>

    <button onclick="window.print()" class="btn-primary no-print">Imprimer cette Facture</button>
    <button class="btn-back no-print" onclick="goBack()">Retour</button>
</div>
@endsection

<script>
    function goBack() {
        window.history.back();
    }
</script>
