<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name', 'quantity', 'price', 'total', 'benefit', 'amount_paid', 'remaining_amount', 'payment_status', 'client', 'phone', 'products_data', 'type', 'original_invoice_id', 'return_type'
    ];

    protected $casts = [
        'products_data' => 'array',
        'benefit' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    // Relation avec les produits de la facture
    public function invoiceProducts()
    {
        return $this->hasMany(InvoiceProduct::class);
    }

    // Relation avec les règlements de facture
    public function reglementFactures()
    {
        return $this->hasMany(ReglementFacture::class);
    }

    // Accessor pour obtenir les produits formatés (compatibilité)
    public function getProductsAttribute()
    {
        // Si on a des relations invoice_products, les utiliser
        if ($this->relationLoaded('invoiceProducts') && $this->invoiceProducts->count() > 0) {
            return $this->invoiceProducts->map(function ($invoiceProduct) {
                return [
                    'product_name' => $invoiceProduct->product_name,
                    'quantity' => $invoiceProduct->quantity,
                    'purchase_price' => $invoiceProduct->purchase_price,
                    'sale_price' => $invoiceProduct->sale_price,
                    'total' => $invoiceProduct->total,
                    'benefit' => $invoiceProduct->benefit,
                    'total_benefit' => $invoiceProduct->total_benefit,
                    'product' => $invoiceProduct->product
                ];
            })->toArray();
        }
        
        // Fallback pour les anciennes factures (JSON ou un seul produit)
        if ($this->products_data) {
            // Vérifier si c'est une chaîne JSON
            if (is_string($this->products_data)) {
                $decoded = json_decode($this->products_data, true);
                return is_array($decoded) ? $decoded : [];
            }
            // Si c'est déjà un tableau
            return is_array($this->products_data) ? $this->products_data : [];
        }
        
        if ($this->product_name) {
            return [[
                'product_name' => $this->product_name,
                'quantity' => $this->quantity,
                'sale_price' => $this->price,
                'total' => $this->total
            ]];
        }
        
        return [];
    }

    // Méthode pour vérifier si c'est une facture multi-produits
    public function isMultiProduct()
    {
        return $this->invoiceProducts()->count() > 1 || 
               !empty($this->products_data) || 
               ($this->invoiceProducts()->count() == 0 && $this->product_name);
    }

    // Accessor pour calculer le bénéfice total de la facture
    public function getTotalBenefitAttribute()
    {
        // Si le champ benefit est défini, l'utiliser en priorité
        if ($this->benefit !== null) {
            return $this->benefit;
        }
        
        // Sinon, calculer à partir des relations invoice_products
        if ($this->relationLoaded('invoiceProducts') && $this->invoiceProducts->count() > 0) {
            return $this->invoiceProducts->sum('total_benefit');
        }
        
        // Fallback pour les anciennes factures
        if ($this->product_name && $this->price && $this->quantity) {
            $salePrice = $this->price; // Dans l'ancien système, price était le prix de vente
            $purchasePrice = 0; // On ne peut pas calculer le bénéfice sans le prix d'achat
            return ($salePrice - $purchasePrice) * $this->quantity;
        }
        
        return 0;
    }

    // Méthode pour vérifier si la facture est payée
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    // Méthode pour vérifier si la facture est partiellement payée
    public function isPartiallyPaid()
    {
        return $this->payment_status === 'partial';
    }

    // Méthode pour vérifier si la facture n'est pas payée
    public function isUnpaid()
    {
        return $this->payment_status === 'unpaid';
    }

    // Méthode pour calculer le pourcentage de paiement
    public function getPaymentPercentageAttribute()
    {
        if ($this->total == 0) return 0;
        return round(($this->amount_paid / $this->total) * 100, 2);
    }

    // Accessor pour calculer le montant restant
    public function getRemainingAmountAttribute($value)
    {
        // Si le champ est défini et non nul, l'utiliser
        if ($value !== null) {
            return $value;
        }
        
        // Sinon, calculer le montant restant
        return max(0, $this->total - $this->amount_paid);
    }

    // Scope pour les factures avec reliquat
    public function scopeWithRemainingAmount($query)
    {
        return $query->whereRaw('(total - amount_paid) > 0');
    }

    // Scope pour les factures payées
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    // Scope pour les factures impayées
    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', 'unpaid');
    }

    // Scope pour les factures partiellement payées
    public function scopePartiallyPaid($query)
    {
        return $query->where('payment_status', 'partial');
    }
}
