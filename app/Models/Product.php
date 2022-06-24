<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Category;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'name', 'details', 'category_id', 'options', 'price', 'tags', 'is_top', 'off', 'enabled'
    ];

    protected $casts = [
        'options' => 'array',
        'tags' => 'array',
    ];

    public function Category()
    {
      return $this->hasOne(Category::class, 'id', 'category_id');
    }
}
