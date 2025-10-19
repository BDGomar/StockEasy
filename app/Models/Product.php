<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'reference', 'reference_id', 'category_id', 'quantity', 'price', 'fournisseur'];

    // Relation avec le modèle Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relation avec le modèle Reference
    public function reference()
    {
        return $this->belongsTo(Reference::class, 'reference_id', 'id');
    }

    public function scopeWithCategory($query, $category)
    {
        return $query->where('category_id', $category);
    }
}

