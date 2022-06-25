<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Category;
use App\Models\Option;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'name', 'image', 'details', 'category_id', 'options', 'price', 'tags', 'is_top', 'off', 'enabled'
    ];

    protected $casts = [
        'options' => 'array',
        'tags' => 'array',
    ];

    public function Category()
    {
      return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function Option($id)
    {
      $q = Option::find($id);
      return $data = $q->name . "-" . $q->value . " (". $q->price .")";
    }
}
