<!-- resources/views/products/entry.blade.php -->
@extends('layouts.app')
<style>
    
</style>
@section('content')
<div class="container">
    <h1>Ajouter ou Mettre à Jour un Produit</h1>
    <form action="{{ route('products.store') }}" method="POST">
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
        
        <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select class="form-control" id="category_id" name="category_id" required>
                <option value="">Sélectionner une catégorie</option>
                @foreach(\App\Models\Category::where('is_active', true)->get() as $category)
                    <option value="{{ $category->id }}" style="color: {{ $category->color }};">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
