<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Bilan extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'montant', 'user_name'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_name', 'name');
    }

    // Ajoutez cette méthode pour convertir la date en objet Carbon
   public function getDateAttribute($value)
   {
       return Carbon::parse($value);
    }
}
