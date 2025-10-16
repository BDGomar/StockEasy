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
    public function showInvoice($id)
{
    $invoice = Invoice::find($id);
    if ($invoice) {
        return view('invoices.show', compact('invoice'));
    } else {
        return redirect()->back()->with('error', 'Facture non trouvée.');
    }
}

}

