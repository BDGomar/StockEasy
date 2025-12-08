<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReglementFacture extends Model
{
    use HasFactory;

    protected $table = 'reglement_factures';

    protected $fillable = [
        'invoice_id',
        'amount',
        'remaining_amount',
        'user_name',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    /**
     * Relation avec la facture
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_name', 'name');
    }
}
