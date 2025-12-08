<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Reference;
use App\Models\History; // Importer le modèle History
use App\Models\Magasin; // Importer le modèle Magasin
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\InvoiceProduct;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\FournisseurProduct;
use App\Models\ReglementFacture; // Importer le modèle ReglementFacture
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

        // Ajouter les données nécessaires pour le modal de transfert
        $magasins = Magasin::all();
        $productsForTransfer = Product::with(['category', 'reference', 'magasin'])->get();

        return view('products.index', compact('products', 'magasins', 'productsForTransfer'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'reference', 'magasin'])->find($id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Produit non trouvé.');
        }

        return view('products.show', compact('product'));
    }

    public function store(Request $request)
    {
        // Validation conditionnelle selon le mode de référence
        $referenceMode = $request->input('reference_mode', 'existing');
        
        // Debug: logger les données reçues
        \Log::info('Product creation request', [
            'reference_mode' => $referenceMode,
            'all_data' => $request->all()
        ]);
        
        if ($referenceMode === 'new') {
            // Validation personnalisée pour new_reference_category_id
            // On ne valide pas exists car on gère le cas où la catégorie n'existe pas
            $request->validate([
                'name' => 'required|string|max:255',
                'new_reference_category_id' => 'nullable|integer',
                'magasin_id' => 'required|exists:magasins,id',
                'quantity' => 'required|integer|min:1',
                'price' => 'required|numeric|min:0',
                'fournisseur' => 'nullable|string|max:80',
            ]);
        } else {
            $request->validate([
                'name' => 'nullable|string|max:255',
                'reference_id' => 'required|exists:product_references,id',
                'magasin_id' => 'required|exists:magasins,id',
                'quantity' => 'required|integer|min:1',
                'price' => 'required|numeric|min:0',
                'fournisseur' => 'nullable|string|max:80',
            ]);
        }

        // Gérer la création ou la récupération de la référence
        try {
            if ($referenceMode === 'new') {
                // Créer une nouvelle référence automatiquement avec le nom du produit
                $productName = trim($request->name);
                // Utiliser la catégorie fournie ou la catégorie par défaut (ID = 1)
                $categoryId = !empty($request->new_reference_category_id) ? (int)$request->new_reference_category_id : 1;
                
                \Log::info('Tentative de création de référence', [
                    'product_name' => $productName,
                    'category_id_requested' => $categoryId,
                    'new_reference_category_id_from_request' => $request->new_reference_category_id
                ]);
                
                if (empty($productName)) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Le nom du produit est requis pour créer une nouvelle référence.');
                }
                
                // Vérifier si la catégorie existe
                $categoryExists = \App\Models\Category::find($categoryId);
                if (!$categoryExists) {
                    // Si la catégorie 1 n'existe pas, utiliser la première catégorie disponible
                    $firstCategory = \App\Models\Category::first();
                    if ($firstCategory) {
                        $categoryId = $firstCategory->id;
                        \Log::info('Catégorie par défaut (ID 1) non trouvée, utilisation de la première catégorie disponible', [
                            'category_id_used' => $categoryId
                        ]);
                    } else {
                        // Aucune catégorie n'existe, créer une catégorie par défaut
                        \Log::warning('Aucune catégorie disponible, création d\'une catégorie par défaut', [
                            'database' => config('database.connections.mysql.database')
                        ]);
                        try {
                            $defaultCategory = \App\Models\Category::create([
                                'name' => 'Divers',
                                'description' => 'Catégorie par défaut créée automatiquement',
                                'is_active' => true,
                            ]);
                            $categoryId = $defaultCategory->id;
                            \Log::info('Catégorie par défaut créée automatiquement', [
                                'category_id' => $categoryId
                            ]);
                        } catch (\Exception $e) {
                            \Log::error('Impossible de créer une catégorie par défaut', [
                                'error' => $e->getMessage(),
                                'database' => config('database.connections.mysql.database')
                            ]);
                            return redirect()->back()
                                ->withInput()
                                ->with('error', 'Aucune catégorie n\'est disponible et impossible d\'en créer une. Veuillez d\'abord créer une catégorie manuellement.');
                        }
                    }
                }
                
                // Vérifier si la référence existe déjà
                $reference = Reference::where('reference', $productName)->first();
                
                if (!$reference) {
                    try {
                        // Créer la nouvelle référence avec le nom du produit et la catégorie par défaut
                        $reference = Reference::create([
                            'reference' => $productName,
                            'categorie_id' => $categoryId,
                        ]);
                        \Log::info('Référence créée avec succès', [
                            'reference' => $productName,
                            'category_id' => $categoryId,
                            'reference_id' => $reference->id
                        ]);
                    } catch (\Illuminate\Database\QueryException $e) {
                        \Log::error('Erreur lors de la création de la référence', [
                            'error' => $e->getMessage(),
                            'code' => $e->getCode(),
                            'sql' => $e->getSql(),
                            'bindings' => $e->getBindings(),
                            'database' => config('database.connections.mysql.database')
                        ]);
                        
                        // Vérifier si c'est une erreur de contrainte de clé étrangère
                        if ($e->getCode() == 23000 || str_contains($e->getMessage(), 'foreign key constraint')) {
                            return redirect()->back()
                                ->withInput()
                                ->with('error', 'Erreur : La catégorie sélectionnée n\'existe pas dans la base de données. Veuillez vérifier que la table "categories" contient des données.');
                        }
                        
                        // Autre erreur
                        return redirect()->back()
                            ->withInput()
                            ->with('error', 'Erreur lors de la création de la référence : ' . $e->getMessage());
                    }
                } else {
                    // Si la référence existe déjà, utiliser la référence existante
                    \Log::info('Référence existante utilisée', [
                        'reference' => $productName,
                        'reference_id' => $reference->id
                    ]);
                }
                
                $referenceId = $reference->id;
            } else {
                // Utiliser la référence existante
                if (empty($request->reference_id)) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Veuillez sélectionner une référence existante.');
                }
                
                $reference = Reference::find($request->reference_id);

                if (!$reference) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Référence introuvable.');
                }

                $referenceId = $request->reference_id;
                $productName = Product::where('reference_id', $referenceId)
                                      ->orderByDesc('id')
                                      ->value('name') ?? $reference->reference;
                
                // Utiliser le nom fourni s'il existe, sinon utiliser celui par défaut
                if ($request->name) {
                    $productName = $request->name;
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création/récupération de la référence', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de la référence: ' . $e->getMessage());
        }

        // Vérifier si le produit existe déjà dans ce magasin
        $product = Product::where('reference_id', $referenceId)
                          ->where('magasin_id', $request->magasin_id)
                          ->first();
        
        if ($product) {
            // Mettre à jour la quantité et le prix du produit existant dans ce magasin
            $product->name = $productName;
            $product->quantity += $request->quantity;
            $product->price = $request->price; // Mettre à jour le prix
            $product->save();
        } else {
            // Créer un nouveau produit pour ce magasin
            try {
                $product = Product::create([
                    'name' => $productName,
                    'reference_id' => $referenceId,
                    'category_id' => $reference->categorie_id, // Utiliser la catégorie de la référence
                    'magasin_id' => $request->magasin_id,
                    'quantity' => $request->quantity,
                    'price' => $request->price,
                    'fournisseur' => $request->fournisseur,
                ]);
                \Log::info('Produit créé avec succès', [
                    'product_id' => $product->id,
                    'name' => $productName,
                    'reference_id' => $referenceId
                ]);
            } catch (\Exception $e) {
                \Log::error('Erreur lors de la création du produit', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'data' => [
                        'name' => $productName,
                        'reference_id' => $referenceId,
                        'magasin_id' => $request->magasin_id
                    ]
                ]);
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Erreur lors de la création du produit : ' . $e->getMessage());
            }
        }

        // Enregistrer l'historique d'entrée avec product_name
        try {
            History::create([
                'product_name' => $product->name,
                'type' => 'entré',
                'quantity' => $request->quantity,
                'user_name' => Auth::user()->name, // Enregistrer le nom de l'utilisateur connecté
            ]);
        } catch (\Exception $e) {
            \Log::warning('Erreur lors de la création de l\'historique (non bloquant)', [
                'error' => $e->getMessage()
            ]);
        }

        $message = 'Produit ajouté ou mis à jour avec succès.';
        if ($referenceMode === 'new') {
            $message .= ' Nouvelle référence créée : ' . $reference->reference;
        }

        return redirect()->back()->with('success', $message);
    }


    public function showExitForm()
    {
        $products = Product::with(['category', 'reference'])->get(); // Récupère tous les produits avec leurs relations
        $magasins = Magasin::all(); // Récupère tous les magasins
        return view('products.exit', compact('products', 'magasins'));
    }


//////////////////////////////////////////////
public function decrement(Request $request)
{
    $request->validate([
        'client' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'magasin_id' => 'required|exists:magasins,id',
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

    // Vérifier chaque produit dans le magasin sélectionné
    foreach ($request->products as $index => $productData) {
        $product = Product::with(['category', 'reference'])
            ->where('name', $productData['name'])
            ->where('magasin_id', $request->magasin_id)
            ->first();
        
        if (!$product) {
            $magasin = \App\Models\Magasin::find($request->magasin_id);
            $errors["products.{$index}.name"] = "Produit '{$productData['name']}' non trouvé dans le magasin '{$magasin->nom}'.";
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
            'magasin_id' => $request->magasin_id,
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
        'magasin_id' => $request->magasin_id,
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
        $magasins = Magasin::all();

        if ($product) {
            return view('products.edit', compact('product', 'magasins'));
        } else {
            return redirect()->route('products.index')->with('error', 'Produit non trouvé.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'reference_id' => 'required|exists:product_references,id',
            'magasin_id' => 'required|exists:magasins,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($id);

        if ($product) {
            $product->name = $request->name;
            $product->reference_id = $request->reference_id;
            $product->magasin_id = $request->magasin_id;
            $product->quantity = $request->quantity;
            $product->price = $request->price;
            
            // Récupérer category_id depuis la référence si disponible
            if ($request->reference_id) {
                $reference = Reference::find($request->reference_id);
                if ($reference && $reference->categorie_id) {
                    $product->category_id = $reference->categorie_id;
                }
            }
            
            $product->save();
            
            if(Auth::user()->role === 'Admin'){
                return redirect()->route('dashboard')->with('success', 'Produit mis à jour avec succès.')->with('active_tab', 'stock');
            }
            elseif(Auth::user()->role === 'Vendeur'){
                return redirect()->route('vendeur.dashboard')->with('success', 'Produit mis à jour avec succès.')->with('active_tab', 'stock');
            }
            else{
                return redirect()->route('gestionnaire.dashboard')->with('success', 'Produit mis à jour avec succès.')->with('active_tab', 'stock');
            }
        } else {
            return redirect()->route('dashboard')->with('error', 'Produit non trouvé.')->with('active_tab', 'stock');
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
    $magasins = Magasin::all(); // Récupère tous les magasins
    return view('products.exit', compact('products', 'magasins'));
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

    // Afficher le formulaire de transfert de stock
    public function showTransferForm()
    {
        $magasins = Magasin::all();
        $products = Product::with(['category', 'reference', 'magasin'])->get();
        
        return view('products.transfer', compact('magasins', 'products'));
    }

    // Traiter le transfert de stock entre magasins
    public function transferStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'from_magasin_id' => 'required|exists:magasins,id',
            'to_magasin_id' => 'required|exists:magasins,id|different:from_magasin_id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        $fromMagasin = Magasin::find($request->from_magasin_id);
        $toMagasin = Magasin::find($request->to_magasin_id);

        // Vérifier que le produit appartient au magasin source
        if ($product->magasin_id != $request->from_magasin_id) {
            return back()->withErrors(['product_id' => 'Ce produit n\'appartient pas au magasin source sélectionné.']);
        }

        // Vérifier que la quantité est disponible
        if ($product->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Quantité insuffisante en stock. Stock disponible: ' . $product->quantity]);
        }

        // Effectuer le transfert
        DB::beginTransaction();
        
        try {
            // Décrémenter la quantité du magasin source
            $product->quantity -= $request->quantity;
            $product->save();

            // Chercher ou créer le produit dans le magasin de destination
            $destinationProduct = Product::where('name', $product->name)
                ->where('category_id', $product->category_id)
                ->where('reference_id', $product->reference_id)
                ->where('magasin_id', $request->to_magasin_id)
                ->first();

            if ($destinationProduct) {
                // Si le produit existe déjà dans le magasin de destination, ajouter la quantité
                $destinationProduct->quantity += $request->quantity;
                $destinationProduct->save();
            } else {
                // Si le produit n'existe pas, le créer dans le magasin de destination
                Product::create([
                    'name' => $product->name,
                    'reference_id' => $product->reference_id,
                    'category_id' => $product->category_id,
                    'quantity' => $request->quantity,
                    'price' => $product->price,
                    'fournisseur' => $product->fournisseur,
                    'magasin_id' => $request->to_magasin_id,
                ]);
            }

            // Enregistrer l'historique du transfert
            History::create([
                'product_name' => $product->name,
                'type' => 'transfert',
                'quantity' => $request->quantity,
                'user_name' => Auth::user()->name,
                'details' => "Transfert de {$fromMagasin->nom} vers {$toMagasin->nom}",
            ]);

            DB::commit();

            return redirect()->back()->with('success', 
                "Transfert effectué avec succès: {$request->quantity} unités de {$product->name} transférées de {$fromMagasin->nom} vers {$toMagasin->nom}.");

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Une erreur est survenue lors du transfert: ' . $e->getMessage()]);
        }
    }

    // Afficher l'inventaire des produits par magasin
    public function showInventory(Request $request)
    {
        $magasinId = $request->input('magasin_id');
        $magasins = Magasin::all();
        
        $query = Product::with(['category', 'magasin']);
        
        if ($magasinId) {
            $query->where('magasin_id', $magasinId);
        }
        
        $products = $query->orderBy('name')->get();
        
        // Charger les références de manière optimisée
        $referenceIds = $products->pluck('reference_id')->filter()->unique();
        $references = \App\Models\Reference::whereIn('id', $referenceIds)->get()->keyBy('id');
        
        // Ajouter les références aux produits
        $products->each(function($product) use ($references) {
            if ($product->reference_id && isset($references[$product->reference_id])) {
                $product->setRelation('reference', $references[$product->reference_id]);
            }
        });
        
        // Calculer les totaux
        $totalProducts = $products->count();
        $totalValue = $products->sum(function($product) {
            return $product->quantity * $product->price;
        });
        $averagePrice = $totalProducts > 0 ? $totalValue / $totalProducts : 0;
        
        return view('products.inventory', compact('products', 'magasins', 'magasinId', 'totalProducts', 'totalValue', 'averagePrice'));
    }

    /**
     * Récupérer les produits d'un magasin spécifique (pour AJAX)
     */
    public function getProductsByMagasin($magasinId)
    {
        $products = Product::with(['reference', 'category'])
            ->where('magasin_id', $magasinId)
            ->orderBy('name')
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'quantity' => $product->quantity,
                    'price' => $product->price,
                    'reference' => $product->reference ? $product->reference->reference : null
                ];
            });

        return response()->json($products);
    }

    // Afficher le formulaire de règlement des crédits
    public function showCreditPaymentForm()
    {
        return view('invoices.credit-payment');
    }

    // Traiter le règlement des crédits
    public function processCreditPayment(Request $request)
    {
        try {
            $request->validate([
                'selected_invoice_id' => 'required|exists:invoices,id',
                'payment_amount' => 'required|numeric|min:0.01'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Données de validation invalides',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        try {
            $invoice = Invoice::findOrFail($request->selected_invoice_id);
            
            // Vérifier que le montant à payer ne dépasse pas le montant restant
            if ($request->payment_amount > $invoice->remaining_amount) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le montant à payer ne peut pas dépasser le montant restant.'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Le montant à payer ne peut pas dépasser le montant restant.');
            }

            // Mettre à jour le montant payé
            $invoice->amount_paid += $request->payment_amount;
            
            // Recalculer le montant restant
            $invoice->remaining_amount = max(0, $invoice->total - $invoice->amount_paid);
            
            // Mettre à jour le statut de paiement
            if ($invoice->remaining_amount == 0) {
                $invoice->payment_status = 'paid';
            } else {
                $invoice->payment_status = 'partial';
            }
            
            $invoice->save();

            // Créer un enregistrement de règlement de facture
            try {
                \Log::info('Tentative de création de règlement de facture', [
                    'invoice_id' => $invoice->id,
                    'amount' => $request->payment_amount,
                    'remaining_amount' => $invoice->remaining_amount,
                    'user_name' => auth()->user()->name ?? 'Système',
                ]);
                
                $reglement = ReglementFacture::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $request->payment_amount,
                    'remaining_amount' => $invoice->remaining_amount,
                    'user_name' => auth()->user()->name ?? 'Système',
                    'description' => 'Règlement de crédit - Facture #' . $invoice->id,
                ]);
                
                \Log::info('Règlement de facture créé avec succès', [
                    'reglement_id' => $reglement->id,
                    'invoice_id' => $reglement->invoice_id,
                ]);
            } catch (\Exception $e) {
                \Log::error('Erreur lors de la création du règlement de facture', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'invoice_id' => $invoice->id,
                    'amount' => $request->payment_amount,
                ]);
                // Ne pas bloquer le processus si l'enregistrement du règlement échoue
            }

            // Retourner les données du paiement pour le modal
            $response = [
                'success' => true,
                'message' => 'Règlement effectué avec succès',
                'payment_data' => [
                    'invoice_id' => $invoice->id,
                    'client' => $invoice->client,
                    'invoice_number' => str_pad($invoice->id, 7, '0', STR_PAD_LEFT),
                    'total_amount' => $invoice->total,
                    'amount_paid_before' => $invoice->amount_paid - $request->payment_amount,
                    'payment_amount' => $request->payment_amount,
                    'remaining_amount' => $invoice->remaining_amount,
                    'payment_date' => now()->format('d/m/Y H:i:s'),
                    'payment_reference' => 'PAY-' . date('YmdHis')
                ]
            ];
            
            \Log::info('Payment response:', $response);
            
            return response()->json($response);

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors du règlement: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Erreur lors du règlement: ' . $e->getMessage());
        }
    }

    /**
     * Afficher le formulaire de retour de produits
     */
    public function showReturnForm()
    {
        $products = Product::with(['category', 'magasin'])->get();
        return view('products.return', compact('products'));
    }

    /**
     * Récupérer les factures d'un client
     */
    public function getClientInvoices($clientName)
    {
        try {
            $invoices = Invoice::where('client', 'like', '%' . $clientName . '%')
                ->with(['invoiceProducts.product'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($invoice) {
                    return [
                        'id' => $invoice->id,
                        'client' => $invoice->client,
                        'total' => $invoice->total,
                        'amount_paid' => $invoice->amount_paid,
                        'remaining_amount' => $invoice->remaining_amount,
                        'created_at' => $invoice->created_at->format('d/m/Y'),
                        'status' => $invoice->remaining_amount <= 0 ? 'paid' : ($invoice->amount_paid > 0 ? 'partial' : 'unpaid'),
                        'products' => $invoice->invoiceProducts->map(function($item) {
                            return [
                                'id' => $item->product_id,
                                'name' => $item->product->name ?? 'Produit supprimé',
                                'quantity' => $item->quantity,
                                'price' => $item->sale_price ?? $item->price ?? 0,
                                'total' => $item->total
                            ];
                        })
                    ];
                });

            return response()->json($invoices);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la récupération des factures: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Afficher le formulaire de traitement du retour
     */
    public function showProcessReturnForm($invoiceId)
    {
        try {
            $invoice = Invoice::with(['invoiceProducts.product'])->findOrFail($invoiceId);
            $products = Product::with(['category', 'magasin'])->get();
            
            return view('products.process-return', compact('invoice', 'products'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Facture non trouvée: ' . $e->getMessage());
        }
    }

    /**
     * Traiter le retour de produits
     */
    public function processReturn(Request $request)
    {
        try {
            \Log::info('Début du traitement de retour', $request->all());
            
            $request->validate([
                'original_invoice_id' => 'required|exists:invoices,id',
                'client_id' => 'required',
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.quantity' => 'required|integer|min:1',
                'products.*.price' => 'required|numeric|min:0',
                'products.*.type' => 'required|in:return,new'
            ]);
            
            \Log::info('Validation réussie');

            DB::beginTransaction();
            \Log::info('Transaction démarrée');

            $originalInvoice = Invoice::findOrFail($request->original_invoice_id);
            $products = $request->products;
            \Log::info('Facture originale trouvée', ['invoice_id' => $originalInvoice->id, 'products_count' => count($products)]);

            // Calculer le total du retour
            $totalReturn = collect($products)->sum(function($product) {
                return $product['quantity'] * $product['price'];
            });

            // Créer une nouvelle facture pour le retour
            $returnInvoice = Invoice::create([
                'client' => $originalInvoice->client,
                'phone' => $originalInvoice->phone,
                'total' => $totalReturn,
                'amount_paid' => 0,
                'remaining_amount' => $totalReturn,
                'type' => 'return',
                'original_invoice_id' => $originalInvoice->id,
                'return_type' => 'credit'
            ]);

            // Ajouter les produits à la facture de retour
            foreach ($products as $productData) {
                $product = Product::findOrFail($productData['product_id']);
                
                // Créer l'entrée dans invoice_products
                InvoiceProduct::create([
                    'invoice_id' => $returnInvoice->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $productData['quantity'],
                    'purchase_price' => $product->price, // Prix d'achat du produit
                    'sale_price' => $productData['price'], // Prix de vente dans le retour
                    'total' => $productData['quantity'] * $productData['price']
                ]);

                if ($productData['type'] === 'return') {
                    // Remettre le produit en stock
                    $product->increment('quantity', $productData['quantity']);
                } else {
                    // Nouveau produit - décrémenter le stock
                    $product->decrement('quantity', $productData['quantity']);
                }
            }

            // Logique de décrémentation intelligente
            $originalTotal = $originalInvoice->total;
            $originalAmountPaid = $originalInvoice->amount_paid;
            $originalRemainingAmount = $originalInvoice->remaining_amount;
            
            // Décrémenter le total
            $originalInvoice->total = max(0, $originalTotal - $totalReturn);
            
            if ($totalReturn > $originalAmountPaid && $totalReturn <= $originalRemainingAmount) {
                // Cas spécial : retour > montant payé ET retour <= reliquat
                // Décrémenter d'abord le reliquat, puis le montant payé si nécessaire
                $remainingAfterReturn = $originalRemainingAmount - $totalReturn;
                $originalInvoice->remaining_amount = max(0, $remainingAfterReturn);
                // Le montant payé reste inchangé dans ce cas
            } elseif ($totalReturn > $originalAmountPaid && $totalReturn > $originalRemainingAmount) {
                // Cas : retour > montant payé ET retour > reliquat
                // Décrémenter d'abord le reliquat, puis le montant payé
                $remainingAfterReturn = 0; // Le reliquat est épuisé
                $excessReturn = $totalReturn - $originalRemainingAmount;
                $originalInvoice->remaining_amount = 0;
                $originalInvoice->amount_paid = max(0, $originalAmountPaid - $excessReturn);
            } else {
                // Cas normal : retour <= montant payé
                // Décrémenter seulement le montant payé
                $originalInvoice->amount_paid = max(0, $originalAmountPaid - $totalReturn);
                // Le reliquat reste inchangé
            }
            
            // Mettre à jour le statut de paiement
            if ($originalInvoice->remaining_amount <= 0) {
                $originalInvoice->payment_status = 'paid';
            } elseif ($originalInvoice->amount_paid > 0) {
                $originalInvoice->payment_status = 'partial';
            } else {
                $originalInvoice->payment_status = 'unpaid';
            }
            
            $originalInvoice->save();

            // Créer un historique
            History::create([
                'user_name' => auth()->user()->name ?? 'Système',
                'product_name' => 'Retour de produits',
                'type' => 'return',
                'quantity' => count($products),
                'details' => json_encode([
                    'action' => 'product_return',
                    'description' => 'Retour de produits - Facture originale #' . $originalInvoice->id,
                    'amount' => $totalReturn,
                    'original_invoice_id' => $originalInvoice->id,
                    'return_invoice_id' => $returnInvoice->id,
                    'return_type' => 'credit',
                    'products_count' => count($products),
                    'original_invoice_updated' => [
                        'old_amount_paid' => $originalInvoice->amount_paid + $totalReturn,
                        'new_amount_paid' => $originalInvoice->amount_paid,
                        'new_remaining_amount' => $originalInvoice->remaining_amount,
                        'new_payment_status' => $originalInvoice->payment_status
                    ]
                ])
            ]);

            DB::commit();
            \Log::info('Transaction commitée - Facture de retour créée', ['return_invoice_id' => $returnInvoice->id]);

            return redirect()->route('products.return.form')->with('success', 'Retour traité avec succès. Facture de retour #' . $returnInvoice->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Erreur lors du traitement du retour', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Erreur lors du traitement du retour: ' . $e->getMessage());
        }
    }

}
