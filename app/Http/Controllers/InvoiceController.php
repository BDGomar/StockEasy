<?php

// app/Http/Controllers/InvoiceController.php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Afficher toutes les factures
    public function index()
    {
        $invoices = Invoice::orderBy('created_at', 'desc')->get(); // Tri décroissant
        return view('invoices.index', compact('invoices'));
    }

    // Afficher une facture spécifique
    public function show($id)
    {
        $invoice = Invoice::with('invoiceProducts.product')->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }
}

