<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Option;

class IndexController extends Controller
{
    public function index()
    {
      $products = Product::get();
      $mostSelling = Product::where('is_top', 1)->get();
      $categories = Category::orderBy('order', 'ASC')->get();
      return view('shop.index', ['products' => $products, 'mostSelling' => $mostSelling, 'categories' => $categories]);
    }

    public function showProduct($id)
    {
      $data = Product::findOrFail($id);
      return view('shop.product', ['data' => $data]);
    }

    public function productDetails($id)
    {
      $product = Product::findOrFail($id);
      $options = Option::whereIn('id', $product->options)->get();
      $data = array([
        'data' => $product,
        'options' => $options,
      ]);
      return $data;
    }

    public function search(Request $request)
    {
      dd($request->all());
    }

    public function addToCard($id,$quantity,$options)
    {
        dd($id,$quantity,$options);
        // $product = Product::findOrFail($id);
        //
        // $cart = session()->get('cart', []);
        //
        // if(isset($cart[$id])) {
        //     $cart[$id]['quantity']++;
        // } else {
        //     $cart[$id] = [
        //         "name" => $product->name,
        //         "quantity" => 1,
        //         "price" => $product->price,
        //         "image" => $product->image
        //     ];
        // }
        //
        // session()->put('cart', $cart);
        // return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
}
