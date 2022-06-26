<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class IndexController extends Controller
{
    public function index()
    {
      $products = Product::get();
      $mostSelling = Product::where('is_top', 1)->get();
      $categories = Category::orderBy('order', 'ASC')->get();
      return view('shop.index', ['products' => $products, 'mostSelling' => $mostSelling, 'categories' => $categories]);
    }

    public function search(Request $request)
    {
      dd($request->all());
    }
}
