<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Product;

class Option extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'options';

    protected $fillable = [
        'product_id', 'name', 'type', 'required', 'value', 'price', 'enabled'
    ];

    protected $casts = [
      'value' => 'array',
      'price' => 'array',
    ];

    public function Product()
    {
      return $this->hasOne(Product::class, 'id', 'product_id');
    }
}
