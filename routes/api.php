<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route pour rechercher un client par numéro de téléphone
Route::get('/search-client', [ProductController::class, 'searchClientByPhone']);

// Route pour rechercher un débiteur et ses factures impayées (sans authentification)
Route::get('/search-debtor', [ProductController::class, 'searchDebtor']);

// Route API pour le paiement de crédit (sans CSRF)
Route::post('/credit-payment', function(\Illuminate\Http\Request $request) {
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
        try {
            \App\Models\ReglementFacture::create([
                'invoice_id' => $invoice->id,
                'amount' => $request->payment_amount,
                'remaining_amount' => $invoice->remaining_amount,
                'user_name' => auth()->user()->name ?? 'Système',
                'description' => 'Règlement de crédit - Facture #' . $invoice->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création du règlement de facture (API)', [
                'error' => $e->getMessage(),
                'invoice_id' => $invoice->id,
            ]);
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
        
        return response()->json($response);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du règlement: ' . $e->getMessage()
        ], 500);
    }
});
