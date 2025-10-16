<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bilan extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'montant', 'user_name'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_name', 'name');
    }

    // Ajoutez cette méthode pour convertir la date en objet Carbon
11    public function getDateAttribute($value)
12    {
13        return Carbon::parse($value);
14    }
}
