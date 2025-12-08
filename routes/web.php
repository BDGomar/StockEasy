<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('accueil', function () {
    return view('accueil');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController; // Ajoutez ce contrôleur pour gérer la redirection selon le rôle

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);


Route::view('/admin/dashboard', 'dashboard')->name('admin.dashboard')->middleware('auth');
Route::view('/gestionnaire/dashboard', 'gestionnaire.dashboard')->name('gestionnaire.dashboard')->middleware('auth');
Route::view('/vendeur/dashboard', 'vendeur.dashboard')->name('vendeur.dashboard')->middleware('auth');



use App\Http\Controllers\ProductController;

// Routes spécifiques AVANT la route resource pour éviter les conflits
Route::get('/products/return', [ProductController::class, 'showReturnForm'])->name('products.return.form')->middleware('auth');
Route::get('/products/return/process/{invoiceId}', [ProductController::class, 'showProcessReturnForm'])->name('products.return.process.form')->middleware('auth');
Route::post('/products/return/process', [ProductController::class, 'processReturn'])->name('products.return.process')->middleware('auth');
Route::get('/api/client-invoices/{clientName}', [ProductController::class, 'getClientInvoices'])->name('api.client-invoices')->middleware('auth');
Route::get('/products/transfer', [ProductController::class, 'showTransferForm'])->name('products.transfer.form')->middleware('auth');
Route::post('/products/transfer', [ProductController::class, 'transferStock'])->name('products.transfer')->middleware('auth');
Route::get('/products/exit', [ProductController::class, 'showProductExitForm'])->name('products.exit');
Route::get('/products/by-magasin/{magasinId}', [ProductController::class, 'getProductsByMagasin'])->name('products.by-magasin');

// Route resource pour les autres opérations CRUD
Route::resource('products', ProductController::class);
// routes/web.php

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
// routes/web.php

Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// Route pour traiter le formulaire de retrait de produit
Route::post('/products/decrement', [ProductController::class, 'decrement'])->name('products.decrement');

// Route pour afficher la liste des débiteurs
Route::get('/debtors', [ProductController::class, 'showDebtors'])->name('debtors.index');

// Route pour afficher l'inventaire
Route::get('/inventory', [ProductController::class, 'showInventory'])->name('products.inventory');

// Route pour afficher le formulaire de règlement des crédits
Route::get('/credit-payment', [ProductController::class, 'showCreditPaymentForm'])->name('credit-payment.form');

// Route pour traiter le règlement des crédits
Route::post('/credit-payment/process', [ProductController::class, 'processCreditPayment'])->name('credit-payment.process');

// Route API simple pour le paiement (sans middleware)
Route::post('/api/credit-payment', function(\Illuminate\Http\Request $request) {
    try {
        $request->validate([
            'selected_invoice_id' => 'required|exists:invoices,id',
            'payment_amount' => 'required|numeric|min:0.01'
        ]);

        $invoice = \App\Models\Invoice::findOrFail($request->selected_invoice_id);
        
        // Vérifier que le montant à payer ne dépasse pas le montant restant
        if ($request->payment_amount > $invoice->remaining_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Le montant à payer ne peut pas dépasser le montant restant.'
            ], 400);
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
        \App\Models\ReglementFacture::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->payment_amount,
            'remaining_amount' => $invoice->remaining_amount,
            'user_name' => auth()->user()->name ?? 'Système',
            'description' => 'Règlement de crédit - Facture #' . $invoice->id,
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
        
        return response()->json($response);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du règlement: ' . $e->getMessage()
        ], 500);
    }
});

// Route API pour rechercher les factures impayées
Route::get('/search-invoices-api', function(\Illuminate\Http\Request $request) {
    $clientName = $request->input('client');
    
    if (!$clientName) {
        return response()->json(['success' => false, 'message' => 'Nom du client requis']);
    }
    
    $invoices = \App\Models\Invoice::where('client', 'LIKE', '%' . $clientName . '%')
        ->where('payment_status', '!=', 'paid')
        ->orderBy('created_at', 'desc')
        ->get();
    
    $invoicesData = $invoices->map(function($invoice) {
        return [
            'id' => $invoice->id,
            'client' => $invoice->client,
            'total' => $invoice->total,
            'amount_paid' => $invoice->amount_paid ?? 0,
            'remaining' => $invoice->remaining_amount ?? ($invoice->total - ($invoice->amount_paid ?? 0)),
            'created_at' => $invoice->created_at->format('d/m/Y'),
            'payment_status' => $invoice->payment_status
        ];
    });
    
    return response()->json([
        'success' => true,
        'invoices' => $invoicesData,
        'count' => $invoicesData->count()
    ]);
});

// Route API pour récupérer les magasins
Route::get('/api/magasins', function() {
    $magasins = \App\Models\Magasin::select('id', 'nom')->get();
    return response()->json($magasins);
});


// Routes pour les catégories avec le nouveau contrôleur
use App\Http\Controllers\CategoryController;
Route::resource('categories', CategoryController::class);

// Route pour récupérer toutes les références
Route::get('/api/products/references', function() {
    $references = \App\Models\Product::whereNotNull('reference')
        ->where('reference', '!=', '')
        ->distinct()
        ->pluck('reference')
        ->map(function($reference) {
            return ['value' => $reference, 'label' => $reference];
        });
    
    return response()->json($references);
})->name('api.products.references');

// Route pour récupérer les produits par magasin
Route::get('/products/by-magasin/{magasinId}', [ProductController::class, 'getProductsByMagasin'])->name('products.by-magasin');

// Route de débogage pour voir toutes les références
Route::get('/debug/references', function() {
    $allProducts = \App\Models\Product::with('category')->get();
    $references = \App\Models\Product::whereNotNull('reference')
        ->where('reference', '!=', '')
        ->distinct()
        ->pluck('reference');
    
    echo "<h2>Débogage des références</h2>";
    echo "<h3>Tous les produits avec leurs références :</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Nom</th><th>Référence</th><th>Catégorie</th><th>Quantité</th><th>Prix</th></tr>";
    
    foreach($allProducts as $product) {
        $reference = $product->reference ?? 'NULL';
        $categoryName = $product->category ? $product->category->name : 'Aucune';
        echo "<tr>";
        echo "<td>{$product->id}</td>";
        echo "<td>{$product->name}</td>";
        echo "<td style='background-color: " . ($reference === 'NULL' ? '#ffebee' : '#e8f5e8') . ";'>{$reference}</td>";
        echo "<td>{$categoryName}</td>";
        echo "<td>{$product->quantity}</td>";
        echo "<td>{$product->price}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3>Références distinctes trouvées par l'API :</h3>";
    echo "<ul>";
    foreach($references as $reference) {
        echo "<li>{$reference}</li>";
    }
    echo "</ul>";
    
    echo "<p><strong>Total de références distinctes :</strong> " . $references->count() . "</p>";
    
    return '';
});

// Route pour tester la fonction JavaScript
Route::get('/debug/test-autocomplete', function() {
    return view('debug.autocomplete-test');
});

// Route pour la recherche de références (gardée pour compatibilité)
Route::get('/api/references/search', function(\Illuminate\Http\Request $request) {
    $query = $request->get('q', '');
    
    if (strlen($query) < 2) {
        return response()->json([]);
    }
    
    $references = \App\Models\Product::whereNotNull('reference')
        ->where('reference', 'like', '%' . $query . '%')
        ->distinct()
        ->pluck('reference')
        ->take(10)
        ->map(function($reference) {
            return ['value' => $reference, 'label' => $reference];
        });
    
    return response()->json($references);
})->name('api.references.search');

// Route pour afficher les produits d'une catégorie spécifique (gardée pour compatibilité)
Route::get('/categories/{category}/products', [ProductController::class, 'showProductsByCategory'])->name('categories.products');

Route::get('/history', [ProductController::class, 'showHistory'])->name('history');

Route::get('/history/filter', [ProductController::class, 'showHistory'])->name('history.filter')->middleware('auth');
Route::get('/transactions', [ProductController::class, 'showHistory'])->name('transactions.index');

use App\Http\Controllers\StatisticsController;

Route::get('/statistics', [StatisticsController::class, 'showStatistics']);
Route::get('/chart', function () {
    return redirect('/charts/generate_chart.php');
});

use App\Http\Controllers\ChartController;

Route::get('/chart/pie', [ChartController::class, 'showPieChart']);

use App\Http\Controllers\AdminController;

Route::get('/admin/set-password', [AdminController::class, 'showSetPasswordForm'])->name('admin.set_password_form');
Route::post('/admin/set-password', [AdminController::class, 'setPassword'])->name('admin.set_password');
Route::post('/admin/delete-history', [AdminController::class, 'deleteHistory'])->name('admin.delete_history');
Route::get('invoices', [ProductController::class, 'showInvoices'])->name('invoices.index');

// routes/web.php

use App\Http\Controllers\InvoiceController;

// Route déplacée plus bas pour éviter les conflits

use App\Http\Controllers\ClientFournisseurController;

Route::get('/clients', [ClientFournisseurController::class, 'showClients'])->name('clients.index');
Route::get('/fournisseurs', [ClientFournisseurController::class, 'showFournisseurs'])->name('fournisseurs.index');
Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');




use App\Http\Controllers\HistoryController;

Route::get('/histories', [HistoryController::class, 'index'])->middleware('auth')->name('histories');


Route::get('/products/exit', [ProductController::class, 'showProductExitForm'])->name('products.exit');



use App\Http\Controllers\BilanController;

Route::get('/bilans', [BilanController::class, 'index'])->name('bilans.index')->middleware('auth');
Route::post('/bilans', [BilanController::class, 'create'])->name('bilans.create')->middleware('auth');
Route::get('/bilans/bilan', [BilanController::class, 'show'])->name('bilans.bilan')->middleware('auth');
Route::get('/bilans/{id}/details', [BilanController::class, 'showDetails'])->name('bilans.details')->middleware('auth');

use App\Http\Controllers\MagasinController;
Route::resource('magasins', MagasinController::class)->middleware('auth');

// Routes pour la recherche et édition de factures
Route::get('/invoices/search', [InvoiceController::class, 'searchView'])->name('invoices.search-view')->middleware('auth');
Route::get('/invoices/search-api', [InvoiceController::class, 'search'])->name('invoices.search');
Route::get('/invoices/{invoice}/edit-form', [InvoiceController::class, 'editForm'])->name('invoices.edit-form')->middleware('auth');
Route::post('/invoices/{invoice}/process-returns', [InvoiceController::class, 'processReturns'])->name('invoices.process-returns')->middleware('auth');
Route::put('/invoices/{invoice}/update', [InvoiceController::class, 'updateInvoice'])->name('invoices.update-invoice')->middleware('auth');

// Route pour afficher une facture spécifique (doit être après les routes spécifiques)
Route::get('/invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');

