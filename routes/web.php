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

Route::resource('products', ProductController::class);
// routes/web.php

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
// routes/web.php

Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// Route pour afficher le formulaire de retrait de produit
Route::get('/exit-product', [ProductController::class, 'showExitForm'])->name('products.exit.form');

// Route pour traiter le formulaire de retrait de produit
Route::post('/products/decrement', [ProductController::class, 'decrement'])->name('products.decrement');

// Route pour afficher la liste des débiteurs
Route::get('/debtors', [ProductController::class, 'showDebtors'])->name('debtors.index');


Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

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

Route::get('/invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');

use App\Http\Controllers\ClientFournisseurController;

Route::get('/clients', [ClientFournisseurController::class, 'showClients'])->name('clients.index');
Route::get('/fournisseurs', [ClientFournisseurController::class, 'showFournisseurs'])->name('fournisseurs.index');
Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/{id}', [ProductController::class, 'showInvoice'])->name('invoices.show');




use App\Http\Controllers\HistoryController;

Route::get('/histories', [HistoryController::class, 'index'])->middleware('auth')->name('histories');


Route::get('/products/exit', [ProductController::class, 'showProductExitForm'])->name('products.exit');



use App\Http\Controllers\BilanController;

Route::get('/bilans', [BilanController::class, 'index'])->name('bilans.index');
Route::post('/bilans', [BilanController::class, 'create'])->name('bilans.create');
Route::get('/bilans/bilan', [BilanController::class, 'show'])->name('bilans.bilan');
