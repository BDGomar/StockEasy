<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'reference', 'category_id', 'quantity', 'price'];

    // Relation avec le modèle Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeWithCategory($query, $category)
    {
        return $query->where('category_id', $category);
    }
}

