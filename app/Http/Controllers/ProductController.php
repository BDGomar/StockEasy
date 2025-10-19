<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Reference;
use App\Models\History; // Importer le modèle History
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\InvoiceProduct;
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
            $products = Product::with('category')
                ->leftJoin('product_references', 'products.reference_id', '=', 'product_references.id')
                ->where('products.name', 'like', "%{$search}%")
                ->select('products.*', 'product_references.reference as reference_name')
                ->get();
        } else {
            $products = Product::with('category')
                ->leftJoin('product_references', 'products.reference_id', '=', 'product_references.id')
                ->select('products.*', 'product_references.reference as reference_name')
                ->get();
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
            'reference_id' => 'required|exists:product_references,id',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
            'fournisseur' => 'nullable|string|max:80',
        ]);

        $product = Product::where('name', $request->name)->where('category_id', $request->category_id)->first();
        if ($product) {
            $product->quantity += $request->quantity;
            $product->save();
        } else {
            Product::create([
                'name' => $request->name,
                'reference_id' => $request->reference_id,
                'category_id' => $request->category_id,
                'quantity' => $request->quantity,
                'price' => $request->price,
                'fournisseur' => $request->fournisseur,
            ]);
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
        $products = Product::with(['category', 'reference'])->get(); // Récupère tous les produits avec leurs relations
        return view('products.exit', compact('products'));
    }


//////////////////////////////////////////////
public function decrement(Request $request)
{
    $request->validate([
        'client' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'amount_paid' => 'required|numeric|min:0',
        'remaining_amount' => 'required|numeric|min:0',
        'products' => 'required|array|min:1',
        'products.*.name' => 'required|string|max:255',
        'products.*.quantity' => 'required|integer|min:1',
        'products.*.sale_price' => 'required|numeric|min:0',
    ]);

    $errors = [];
    $productsData = [];
    $totalInvoice = 0;

    // Vérifier chaque produit
    foreach ($request->products as $index => $productData) {
        $product = Product::with(['category', 'reference'])->where('name', $productData['name'])->first();
        
        if (!$product) {
            $errors["products.{$index}.name"] = "Produit '{$productData['name']}' non trouvé.";
            continue;
        }

        if ($product->quantity < $productData['quantity']) {
            $errors["products.{$index}.quantity"] = "Quantité insuffisante en stock pour '{$product->name}'. Stock disponible: {$product->quantity}";
            continue;
        }

        // Calculer le total pour ce produit
        $productTotal = $productData['quantity'] * $productData['sale_price'];
        $totalInvoice += $productTotal;

        $productsData[] = [
            'product' => $product,
            'quantity' => $productData['quantity'],
            'sale_price' => $productData['sale_price'],
            'total' => $productTotal
        ];
    }

    // S'il y a des erreurs, retourner avec les erreurs
    if (!empty($errors)) {
        return back()->withErrors($errors);
    }

    // Créer ou récupérer le client
    $client = Client::firstOrCreate(
        ['name' => $request->client],
        ['phone' => $request->phone]
    );

    // Traiter chaque produit
    foreach ($productsData as $productData) {
        $product = $productData['product'];
        
        // Décrémenter la quantité
        $product->quantity -= $productData['quantity'];
        $product->save();

        // Enregistrer l'historique de sortie
        History::create([
            'product_name' => $product->name,
            'type' => 'sortie',
            'quantity' => $productData['quantity'],
            'user_name' => Auth::user()->name,
        ]);
    }

    // Calculer le bénéfice total
    $totalBenefit = 0;
    foreach ($productsData as $productData) {
        $benefitPerProduct = ($productData['sale_price'] - $productData['product']->price) * $productData['quantity'];
        $totalBenefit += $benefitPerProduct;
    }

    // Déterminer le statut de paiement
    $amountPaid = $request->amount_paid;
    $remainingAmount = $request->remaining_amount;
    $paymentStatus = 'unpaid';
    
    if ($remainingAmount <= 0) {
        $paymentStatus = 'paid';
    } elseif ($amountPaid > 0) {
        $paymentStatus = 'partial';
    }

    // Créer une facture
    $invoice = Invoice::create([
        'client' => $request->client,
        'phone' => $request->phone,
        'total' => $totalInvoice,
        'benefit' => $totalBenefit,
        'amount_paid' => $amountPaid,
        'remaining_amount' => $remainingAmount,
        'payment_status' => $paymentStatus,
    ]);

    // Créer les enregistrements invoice_products pour chaque produit
    foreach ($productsData as $productData) {
        InvoiceProduct::create([
            'invoice_id' => $invoice->id,
            'product_id' => $productData['product']->id,
            'product_name' => $productData['product']->name,
            'quantity' => $productData['quantity'],
            'purchase_price' => $productData['product']->price, // Prix d'achat
            'sale_price' => $productData['sale_price'], // Prix de vente
            'total' => $productData['total'],
        ]);
    }

    // Rediriger vers la page de la facture
    return redirect()->route('invoices.show', $invoice->id)
        ->with('success', 'La vente a été enregistrée avec succès et la facture a été créée.');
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
        $product = Product::with(['category', 'reference'])->find($id);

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
            'reference_id' => 'required|exists:product_references,id',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($id);

        if ($product) {
            $product->name = $request->name;
            $product->reference_id = $request->reference_id;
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

        $products = Product::with(['category', 'reference'])
            ->where('name', 'like', "%{$searchTerm}%")
            ->orWhereHas('reference', function($query) use ($searchTerm) {
                $query->where('reference', 'like', "%{$searchTerm}%");
            })
            ->get();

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
    $products = Product::with(['category', 'reference'])->get(); // Récupère tous les produits avec leurs relations
    return view('products.exit', compact('products'));
}

    // Afficher la liste des débiteurs
    public function showDebtors()
    {
        $debtors = Invoice::withRemainingAmount()
            ->with('invoiceProducts')
            ->orderBy('remaining_amount', 'desc')
            ->get()
            ->groupBy('client');
        
        return view('invoices.debtors', compact('debtors'));
    }

    // Rechercher un client par numéro de téléphone (API)
    public function searchClientByPhone(Request $request)
    {
        $phone = $request->input('phone');
        
        if (!$phone) {
            return response()->json([
                'success' => false,
                'message' => 'Numéro de téléphone requis'
            ], 400);
        }
        
        // Rechercher le client par numéro de téléphone
        $client = Client::where('phone', $phone)->first();
        
        if ($client) {
            return response()->json([
                'success' => true,
                'client' => [
                    'id' => $client->id,
                    'name' => $client->name,
                    'phone' => $client->phone
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ]);
        }
    }

}
