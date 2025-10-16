<?php

// app/Http/Controllers/InvoiceController.php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Afficher une facture spécifique
    public function index()
    {
        $invoices = Invoice::orderBy('created_at', 'desc')->get(); // Tri décroissant
        return view('invoices.index', compact('invoices'));
    }
    Route::get('/invoices/{id}', [ProductController::class, 'showInvoice'])->name('invoices.show');

}

