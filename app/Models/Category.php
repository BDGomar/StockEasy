<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relation avec les produits
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    // Scope pour les catégories actives
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessor pour le nombre de produits
    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }
}
