<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'reference_id', 'category_id', 'magasin_id', 'quantity', 'price'];

    // Relation avec le modèle Category (category_id est automatiquement récupéré depuis la référence)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relation avec le modèle Reference
    public function reference()
    {
        return $this->belongsTo(Reference::class, 'reference_id', 'id');
    }
    
    // Méthode pour obtenir la référence directement
    public function getReferenceAttribute()
    {
        if (!$this->reference_id) {
            return null;
        }
        
        return \App\Models\Reference::find($this->reference_id);
    }

    public function magasin()
    {
        return $this->belongsTo(Magasin::class);
    }

    public function scopeWithCategory($query, $category)
    {
        return $query->where('category_id', $category);
    }
}

