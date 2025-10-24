<!-- resources/views/products/entry.blade.php -->
@extends('layouts.app')
<style>
    .container{
        padding: 200px !important;
    }
</style>
@section('content')
<div class="container">
    <h1>Ajouter ou Mettre à Jour un Produit</h1>
    <form action="{{ route('products.storeOrUpdate') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nom du produit</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantité</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <div class="form-group">
            <label for="price">Prix</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" required>
        </div>


        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
