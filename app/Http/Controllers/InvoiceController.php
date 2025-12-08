<?php

// app/Http/Controllers/InvoiceController.php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Magasin;
use App\Models\InvoiceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    // Afficher les factures (par défaut du jour)
    public function index(Request $request)
    {
        $query = Invoice::query();
        $filters = [
            'startDate' => $request->input('startDate'),
            'endDate'   => $request->input('endDate'),
            'client'    => $request->input('client')
        ];
        
        if (!empty($filters['startDate'])) {
            $query->whereDate('created_at', '>=', $filters['startDate']);
        }
        
        if (!empty($filters['endDate'])) {
            $query->whereDate('created_at', '<=', $filters['endDate']);
        }
        
        if (!empty($filters['client'])) {
            $query->where('client', 'like', '%' . $filters['client'] . '%');
        }
        
        $invoices = $query->orderBy('created_at', 'desc')->get();

        if ($request->expectsJson() || $request->isJson()) {
            return response()->json([
                'invoices' => $invoices
            ]);
        }

        return view('invoices.index', compact('invoices'));
    }

    // Afficher une facture spécifique
    public function show($id)
    {
        $invoice = Invoice::with('invoiceProducts.product')->findOrFail($id);
        
        // Convertir le montant en lettres
        $totalInWords = $this->numberToWords($invoice->total);
        
        return view('invoices.show', compact('invoice', 'totalInWords'));
    }

    /**
     * Convertit un nombre en lettres (français)
     */
    private function numberToWords($number)
    {
        $ones = [
            '', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf',
            'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'
        ];

        $tens = [
            '', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'
        ];

        $hundreds = [
            '', 'cent', 'deux cents', 'trois cents', 'quatre cents', 'cinq cents', 'six cents', 'sept cents', 'huit cents', 'neuf cents'
        ];

        $thousands = [
            '', 'mille', 'millions', 'milliards'
        ];

        if ($number == 0) {
            return 'zéro';
        }

        $result = '';
        $integerPart = (int)$number;
        $decimalPart = round(($number - $integerPart) * 100);

        // Gestion des millions
        if ($integerPart >= 1000000) {
            $millions = intval($integerPart / 1000000);
            $result .= $this->convertHundreds($millions, $ones, $tens, $hundreds) . ' millions ';
            $integerPart %= 1000000;
        }

        // Gestion des milliers
        if ($integerPart >= 1000) {
            $thousandsPart = intval($integerPart / 1000);
            if ($thousandsPart == 1) {
                $result .= 'mille ';
            } else {
                $result .= $this->convertHundreds($thousandsPart, $ones, $tens, $hundreds) . ' mille ';
            }
            $integerPart %= 1000;
        }

        // Gestion des centaines, dizaines et unités
        if ($integerPart > 0) {
            $result .= $this->convertHundreds($integerPart, $ones, $tens, $hundreds);
        }

        // Gestion des décimales (centimes)
        if ($decimalPart > 0) {
            $result .= ' virgule ' . $this->convertHundreds($decimalPart, $ones, $tens, $hundreds);
        }

        return trim($result);
    }

    private function convertHundreds($number, $ones, $tens, $hundreds)
    {
        $result = '';

        // Centaines
        if ($number >= 100) {
            $hundred = intval($number / 100);
            if ($hundred == 1) {
                $result .= 'cent';
            } else {
                $result .= $ones[$hundred] . ' cent';
            }
            $number %= 100;
            if ($number > 0) {
                $result .= ' ';
            }
        }

        // Dizaines et unités
        if ($number >= 20) {
            $ten = intval($number / 10);
            $unit = $number % 10;
            
            if ($ten == 7) {
                $result .= 'soixante-' . $ones[$unit + 10];
            } elseif ($ten == 9) {
                $result .= 'quatre-vingt-' . $ones[$unit + 10];
            } else {
                $result .= $tens[$ten];
                if ($unit > 0) {
                    $result .= '-' . $ones[$unit];
                }
            }
        } elseif ($number >= 1) {
            $result .= $ones[$number];
        }

        return $result;
    }

    // Afficher la vue de recherche
    public function searchView()
    {
        return view('invoices.search');
    }

    // Recherche de factures (API)
    public function search(Request $request)
    {
        $query = Invoice::query();

        // Filtre par nom de client
        if ($request->filled('client')) {
            $query->where('client', 'like', '%' . $request->client . '%');
        }

        // Filtre par date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filtre par numéro de facture
        if ($request->filled('invoice_number')) {
            $query->where('id', $request->invoice_number);
        }

        $invoices = $query->orderBy('created_at', 'desc')->get();

        return response()->json($invoices);
    }

    // Afficher le formulaire d'édition
    public function editForm($id)
    {
        $invoice = Invoice::with('invoiceProducts')->findOrFail($id);
        $products = Product::with(['category', 'reference'])->get();

        return view('invoices.edit', compact('invoice', 'products'));
    }

    // Traiter les retours de produits
    public function processReturns(Request $request, $id)
    {
        try {
            $invoice = Invoice::with('invoiceProducts')->findOrFail($id);
            $returns = $request->input('returns', []);
            
            $totalReturnValue = 0;
            $returnedProducts = [];
            
            foreach ($returns as $return) {
                $productId = $return['product_id'];
                $returnQuantity = $return['quantity'];
                
                if ($returnQuantity > 0) {
                    // Trouver le produit dans la facture
                    $invoiceProduct = $invoice->invoiceProducts->where('product_id', $productId)->first();
                    
                    if ($invoiceProduct && $returnQuantity <= $invoiceProduct->quantity) {
                        // Remettre le produit en stock
                        $product = Product::find($productId);
                        if ($product) {
                            $product->quantity += $returnQuantity;
                            $product->save();
                            
                            $returnValue = $returnQuantity * $invoiceProduct->sale_price;
                            $totalReturnValue += $returnValue;
                            
                            $returnedProducts[] = [
                                'name' => $product->name,
                                'quantity' => $returnQuantity,
                                'value' => $returnValue
                            ];
                            
                            // Mettre à jour la quantité dans la facture
                            $invoiceProduct->quantity -= $returnQuantity;
                            $invoiceProduct->save();
                        }
                    }
                }
            }
            
            // Mettre à jour le total de la facture
            $invoice->total -= $totalReturnValue;
            $invoice->remaining_amount = max(0, $invoice->remaining_amount - $totalReturnValue);
            
            // Recalculer le total à partir des produits restants
            $newTotal = 0;
            foreach ($invoice->invoiceProducts as $invoiceProduct) {
                $newTotal += $invoiceProduct->quantity * $invoiceProduct->sale_price;
            }
            $invoice->total = $newTotal;
            
            // Ajuster le montant payé si nécessaire
            if ($invoice->amount_paid > $invoice->total) {
                $invoice->amount_paid = $invoice->total;
            }
            
            // Recalculer le reliquat
            $invoice->remaining_amount = max(0, $invoice->total - $invoice->amount_paid);
            
            $invoice->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Retours traités avec succès',
                'data' => [
                    'total_return_value' => $totalReturnValue,
                    'returned_products' => $returnedProducts,
                    'new_invoice_total' => $invoice->total
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du traitement des retours: ' . $e->getMessage()
            ], 500);
        }
    }

    // Mettre à jour une facture
    public function updateInvoice(Request $request, $id)
    {
        try {
            $request->validate([
                'client' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'amount_paid' => 'required|numeric|min:0',
                'remaining_amount' => 'required|numeric|min:0',
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.quantity' => 'required|integer|min:1',
                'products.*.price' => 'required|numeric|min:0'
            ]);

            DB::beginTransaction();

            $invoice = Invoice::findOrFail($id);
            
            // Calculer le nouveau total
            $newTotal = collect($request->products)->sum(function($product) {
                return $product['quantity'] * $product['price'];
            });

            // Mettre à jour la facture
            $invoice->update([
                'client' => $request->client,
                'phone' => $request->phone,
                'total' => $newTotal,
                'amount_paid' => $request->amount_paid,
                'remaining_amount' => $request->remaining_amount,
                'payment_status' => $request->remaining_amount > 0 ? 'partial' : 'paid'
            ]);

            // Supprimer les anciens produits
            InvoiceProduct::where('invoice_id', $invoice->id)->delete();

            // Ajouter les nouveaux produits
            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['product_id']);
                
                InvoiceProduct::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $productData['quantity'],
                    'purchase_price' => $product->price,
                    'sale_price' => $productData['price'],
                    'total' => $productData['quantity'] * $productData['price']
                ]);

                // Mettre à jour le stock
                if (isset($productData['isExisting']) && $productData['isExisting']) {
                    // Produit existant - pas de changement de stock
                    continue;
                } else {
                    // Nouveau produit - décrémenter le stock
                    $product->decrement('quantity', $productData['quantity']);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Facture mise à jour avec succès',
                'invoice' => $invoice
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Erreur lors de la mise à jour de la facture', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }
}

