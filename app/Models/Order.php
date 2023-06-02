<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Product;
use App\Models\User;
use App\Models\Option;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orders';

    protected $fillable = [
        'order_id', 'user_id', 'products', 'price', 'details', 'authority', 'status'
    ];

    protected $casts = [
        'products' => 'array',
    ];

    public function Product($id)
    {
      return Product::find($id);
    }

    public function User()
    {
      return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function Option($id)
    {
      return Option::find($id);
    }

    public function Status($id)
    {
      if ($id == 1) {
        return '<span class="text-warning"> درحال بررسی </span>';
      }
      elseif ($id == 2) {
        return '<span class="text-success"> انجام شده </span>';
      }
      elseif ($id == 3) {
        return '<span class="text-danger"> لغو شده </span>';
      }
    }

    public function OptionPrice($id,$name)
    {
      $option = Option::find($id);
      $index = array_search($name,$option->value);
      return $option->price[$index];
    }
}
