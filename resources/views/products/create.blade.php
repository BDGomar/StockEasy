@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un nouveau produit</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="category">Catégorie</label>
            <input type="text" class="form-control" id="category" name="category" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantité</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <div class="form-group">
            <label for="price">Prix</label>
            <input type="text" class="form-control" id="price" name="price" required>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>

    <a href="{{ url('/dashboard') }}" class="btn btn-secondary mt-2">Retour à la liste des produits</a>
    <a href="{{ url('/dashboard') }}" class="btn btn-info mt-2">Retour au Tableau de Bord</a>
</div>
@endsection
