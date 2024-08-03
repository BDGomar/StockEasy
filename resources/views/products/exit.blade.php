<!-- resources/views/products/exit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Sortie de Produit</h1>
    


    <form action="{{ route('products.decrement') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nom du produit :</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantité :</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer la Sortie</button>
    </form>
</div>
@endsection
