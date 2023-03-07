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
      if ($q) {
        $array = [
          'has_data' => 1,
          'name' => $q->name,
          'type' => $q->type,
          'required' => $q->required,
          'data' => array()
        ];
        foreach ($q->value as $k => $v) {
          $arr = array(
            'value' => $v,
            'price' => $q->price[$k]
          );
          array_push($array["data"],$arr);
        }
      } else {
        $array = [
          'has_data' => 0,
          'name' => '-',
          'type' => 'select',
          'required' => 0,
          'data' => '-'
        ];
      }
      return $data = $array;
    }

}
