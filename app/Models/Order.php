<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_id', 'user_id', 'products', 'price', 'details', 'status'
    ];

    protected $casts = [
        'products' => 'array',
    ];

    public function Product($id)
    {
      return Product::find($id);
    }

    public function Option($id)
    {
      return Option::find($id);
    }
}
