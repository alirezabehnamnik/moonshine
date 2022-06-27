<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Product;

class Card extends Model
{
    use HasFactory;

    protected $table = 'card';

    protected $fillable = [
        'user_id', 'product_id', 'quantity', 'options', 'details'
    ];

    protected $casts = [
        'products' => 'array',
    ];

    public function User()
    {
      return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function Product()
    {
      return $this->hasOne(Product::class, 'id', 'product_id');
    }

}
