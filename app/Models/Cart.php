<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Product;
use App\Models\Option;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';

    protected $fillable = [
        'user_id', 'product_id', 'quantity', 'options', 'details'
    ];

    public function User()
    {
      return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function Product()
    {
      return $this->hasOne(Product::class, 'id', 'product_id');
    }

    public function Option($id)
    {
      return Option::find($id);
    }

    public function OptionPrice($id,$name)
    {
      $option = Option::find($id);
      $index = array_search($name,$option->value);
      return $option->price[$index];
    }

}
