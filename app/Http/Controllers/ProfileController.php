<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Afficher le formulaire de création
    public function create()
    {
        return view('products.create');
    }

    // Enregistrer un nouveau produit
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'designation' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        // Création du produit
        Product::create($request->all());

        // Redirection vers la liste des produits avec un message de succès
        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès.');
    }

    // Afficher la liste des produits
    public function index()
    {
        $products = Product::all(); // Récupère tous les produits
        return view('products.index', compact('products'));
    }
}
