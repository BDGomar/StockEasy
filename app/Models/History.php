<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name', 'type', 'quantity', 'user_name', 'details'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_name', 'name');
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_name', 'name');
}

}
