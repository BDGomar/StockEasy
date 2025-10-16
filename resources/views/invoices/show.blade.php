<!-- resources/views/invoices/show.blade.php -->
@extends('layouts.app')
<style>
    /* public/css/print.css */
    @media print {
        body {
            font-family: 'Courier New', Courier, monospace;
        }

        .container {
            width: 80%;
            margin: 0;
            padding: 0;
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
    }

    body {
        font-family: 'Courier New', Courier, monospace;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 80mm;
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
        font-size: 1.2em;
        margin-bottom: 10px;
    }

    h2 {
        font-size: 1em;
        margin-bottom: 5px;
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

        <p><strong>Article:</strong> {{ $invoice->product_name }}</p>
        <p><strong>Client:</strong> {{ $invoice->client }}</p>
        <hr>
        <p><strong>Quantité:</strong> {{ $invoice->quantity }}</p>
        <p><strong>Prix Unitaire:</strong> {{ number_format($invoice->price, 2, ',', ' ') }} FCFA</p>
        <p><strong>Total:</strong> {{ number_format($invoice->total, 2, ',', ' ') }} FCFA</p>
        <hr>
        <p><strong>Date:</strong> {{ $invoice->created_at->format('d/m/Y H:i:s') }}</p>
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
