<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\History; // Importer le modèle History
use Carbon\Carbon;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $products = Product::where('name', 'like', "%{$search}%")->get();
        } else {
            $products = Product::all();
        }

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::where('name', $request->name)->first();
        if ($product) {
            $product->quantity += $request->quantity;
            $product->save();
        } else {
            Product::create($request->all());
            $product = Product::where('name', $request->name)->first(); // Rechercher le produit nouvellement créé
        }

        // Enregistrer l'historique d'entrée avec product_name
        History::create([
            'product_name' => $product->name,
            'type' => 'entré',
            'quantity' => $request->quantity,
        ]);

        return redirect()->back()->with('success', 'Produit ajouté ou mis à jour avec succès.');
    }


    public function showExitForm()
    {
        return view('products.exit');
    }

    public function decrement(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
    ]);

    $product = Product::where('name', $request->name)->first();

    if ($product) {
        if ($product->quantity >= $request->quantity) {
            $product->quantity -= $request->quantity;
            $product->save();

            // Enregistrer l'historique de sortie avec product_name
            History::create([
                'product_name' => $product->name,
                'type' => 'sortie',
                'quantity' => $request->quantity,
            ]);

            return redirect()->back()->with('success', 'Quantité retirée avec succès.');
        } else {
            return redirect()->back()->with('error', 'Quantité insuffisante.');
        }
    } else {
        return redirect()->back()->with('error', 'Produit non trouvé.');
    }
}



    public function destroy($id)
    {
        $product = Product::find($id);

        if ($product) {
            $product->delete();

            return redirect()->route('dashboard')->with('success', 'Produit supprimé avec succès.');
        } else {
            return redirect()->route('products.index')->with('error', 'Produit non trouvé.');
        }
    }

    public function edit($id)
    {
        $product = Product::find($id);

        if ($product) {
            return view('products.edit', compact('product'));
        } else {
            return redirect()->route('products.index')->with('error', 'Produit non trouvé.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($id);

        if ($product) {
            $product->name = $request->name;
            $product->category = $request->category;
            $product->quantity = $request->quantity;
            $product->price = $request->price;
            $product->save();

            return redirect()->route('dashboard')->with('success', 'Produit mis à jour avec succès.');
        } else {
            return redirect()->route('products.index')->with('error', 'Produit non trouvé.');
        }
    }

    //fonction de recherche
    public function search(Request $request)
    {
        $searchTerm = $request->input('search');

        $products = Product::where('name', 'like', "%{$searchTerm}%")->get();

        return view('products.index', compact('products'));
    }

    //categories
    public function showCategories()
    {
        // Récupère toutes les catégories distinctes
        $categories = Product::select('category')->distinct()->get();

        // Retourne la vue avec les catégories
        return view('categories.index', compact('categories'));
    }

    //Categorie
    public function showProductsByCategory($category)
    {
        // Récupère tous les produits pour une catégorie spécifique
        $products = Product::where('category', $category)->get();

        // Retourne la vue avec les produits et la catégorie
        return view('categories.products', compact('products', 'category'));
    }


    // pour afficher l'historique et faire un filtrage
    public function showHistory(Request $request)
    {
        $type = $request->input('type'); // Ajouter le paramètre type

        $histories = History::query(); // Démarrer la requête

        if ($type) {
            $histories = $histories->where('type', $type);
        }

        $histories = $histories->get();

        return view('products.history', compact('histories'));
    }





}
