@extends('layouts.app')
<style>
    #table{
        text-align: center;
    }
    #buton {
            margin-top: 50px;
            height: 50px;
            width: 100px;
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
@section('content')
<div class="container">
    <h1 class="mb-4">Liste des Factures</h1>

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
                        <tr>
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
            <button class="btn-primary no-print" onclick="goBack()" id="buton">Retour</button>
            <button onclick="window.print()" class="btn btn-success no-print">Imprimer le tablesau de factures</button>

        </div>
    @endif
</div>
@endsection
<script>
    function goBack() {
        window.history.back();
    }
</script>
