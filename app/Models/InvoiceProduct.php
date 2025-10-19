<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'product_id',
        'product_name',
        'quantity',
        'purchase_price',
        'sale_price',
        'total'
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Accessor pour calculer le bénéfice par produit
    public function getBenefitAttribute()
    {
        return $this->sale_price - $this->purchase_price;
    }

    // Accessor pour calculer le bénéfice total (bénéfice unitaire × quantité)
    public function getTotalBenefitAttribute()
    {
        return $this->benefit * $this->quantity;
    }

    // Relation avec la facture
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Relation avec le produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
