<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\History; // Importer le modèle History
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\FournisseurProduct;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $products = Product::with('category')->where('name', 'like', "%{$search}%")->get();
        } else {
            $products = Product::with('category')->get();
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
            'reference' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::where('name', $request->name)->where('category_id', $request->category_id)->first();
        if ($product) {
            $product->quantity += $request->quantity;
            $product->save();
        } else {
            Product::create($request->all());
            $product = Product::where('name', $request->name)->where('category_id', $request->category_id)->first(); // Rechercher le produit nouvellement créé
        }

        // Enregistrer l'historique d'entrée avec product_name
        History::create([
            'product_name' => $product->name,
            'type' => 'entré',
            'quantity' => $request->quantity,
            'user_name' => Auth::user()->name, // Enregistrer le nom de l'utilisateur connecté
        ]);

        return redirect()->back()->with('success', 'Produit ajouté ou mis à jour avec succès.');
    }


    public function showExitForm()
    {
        $products = Product::all(); // Récupère tous les produits
        return view('products.exit', compact('products'));
    }


//////////////////////////////////////////////
public function decrement(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'client' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20' // Ajouté ici pour valider le téléphone, si fourni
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
                'user_name' => Auth::user()->name, // Enregistrer le nom de l'utilisateur connecté
            ]);

            // Créer ou récupérer le client
            $client = Client::firstOrCreate(
                ['name' => $request->client],
                ['phone' => $request->phone]
            );

            // Créer une facture
            $total = $product->price * $request->quantity;
            $invoice = Invoice::create([
                'product_name' => $product->name,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'total' => $total,
                'client' => $request->client,
            ]);

            // Rediriger vers la page de la facture
            return redirect()->route('invoices.show', $invoice->id)
                ->with('success', 'La sortie a été enregistrée avec succès et la facture a été créée.');
            } else {
                // Gérer l'erreur : quantité insuffisante
                return back()->withErrors(['quantity' => 'Quantité insuffisante en stock.']);
            }
        } else {
            // Gérer l'erreur : produit non trouvé
            return back()->withErrors(['name' => 'Produit non trouvé.']);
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
            'reference' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($id);

        if ($product) {
            $product->name = $request->name;
            $product->reference = $request->reference;
            $product->category_id = $request->category_id;
            $product->quantity = $request->quantity;
            $product->price = $request->price;
            $product->save();
            if(Auth::user()->role === 'Admin'){
                return redirect()->route('dashboard')->with('success', 'Produit mis à jour avec succès.');
            }
            elseif(Auth::user()->role === 'Vendeur'){
                return redirect()->route('products.index')->with('success', 'Produit mis à jour avec');
            }
            else{
                return redirect()->route('gestionnaire.dashboard')->with('success', 'Produit mis à jour avec');
            }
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

    // Afficher les produits d'une catégorie spécifique (pour compatibilité)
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

         // Si l'utilisateur n'est pas admin, on filtre par son nom d'utilisateur
        if (Auth::user()->role !== 'Admin') {
            $histories = $histories->where('user_name', Auth::user()->name);
        }


        if ($type) {
            $histories = $histories->where('type', $type);
        }

        $histories = $histories->orderBy('created_at', 'desc')->get();


        return view('products.history', compact('histories'));
    }


    public function showInvoices()
    {
        $invoices = Invoice::all();
        return view('invoices.index', compact('invoices'));
    }

    public function showInvoice($id)
    {
        // Récupérer la facture par son ID
        $invoice = Invoice::find($id);

        // Vérifier si la facture existe
        if ($invoice) {
            // Retourner la vue avec les données de la facture
            return view('invoices.show', compact('invoice'));
        } else {
            // Rediriger avec un message d'erreur si la facture n'existe pas
            return redirect()->back()->with('error', 'Facture non trouvée.');
        }
    }

    public function showProductExitForm()
{
    $products = Product::all(); // Récupère tous les produits
    return view('products.exit', compact('products'));
}

}
