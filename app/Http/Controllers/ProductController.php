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
        $request->validate([
            'name' => 'required|string|max:255',
            'reference_id' => 'required|exists:product_references,id',
            'magasin_id' => 'required|exists:magasins,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
            'fournisseur' => 'nullable|string|max:80',
        ]);

        // Vérifier si le produit existe déjà dans ce magasin
        $product = Product::where('name', $request->name)
                          ->where('magasin_id', $request->magasin_id)
                          ->first();
        
        if ($product) {
            // Mettre à jour la quantité et le prix du produit existant dans ce magasin
            $product->quantity += $request->quantity;
            $product->price = $request->price; // Mettre à jour le prix
            $product->save();
        } else {
            // Créer un nouveau produit pour ce magasin
            $product = Product::create([
                'name' => $request->name,
                'reference_id' => $request->reference_id,
                'magasin_id' => $request->magasin_id,
                'quantity' => $request->quantity,
                'price' => $request->price,
                'fournisseur' => $request->fournisseur,
            ]);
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

            // Créer un historique de paiement
            History::create([
                'action' => 'credit_payment',
                'description' => 'Règlement de crédit - Facture #' . $invoice->id,
                'amount' => $request->payment_amount,
                'user_name' => auth()->user()->name ?? 'Système',
                'details' => json_encode([
                    'invoice_id' => $invoice->id,
                    'remaining_amount' => $invoice->remaining_amount
                ])
            ]);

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
                    'products_count' => count($products)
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
