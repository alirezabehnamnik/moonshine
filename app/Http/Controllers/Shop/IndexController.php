<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Product;
use App\Models\Category;
use App\Models\Option;
use App\Models\Cart;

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

    public function addToCart(Request $request)
    {
        if ($request->options) {
          $options = $request->options;
          for ($i=0; $i < count($options) ; $i++) {
            $data = Option::find($options[$i]['id']);
            $options[$i]['price'] = $data->price;
          }
          $options = json_encode($options);
        } else {
          $options = null;
        }
        $sql = Cart::create([
          'user_id' => Auth::user()->id,
          'product_id' => $request->product_id,
          'quantity' => $request->quantity,
          'details' => $request->details,
          'options' => $options,
        ]);
        notify()->success('محصول با موفقیت به سبد خرید اضافه شد.', 'موفقیت آمیز');
        return response()->json(['success' => 'Done']);
    }

    public function removeFromCart($id)
    {
      $data = Cart::find($id)->delete();
      notify()->success('محصول با موفقیت از سبد خرید حذف شد.', 'موفقیت آمیز');
      return redirect()->back();
    }

    public function order()
    {
      $data = Cart::where('user_id', Auth::user()->id)->get();
      return view('shop.order', ['data' => $data]);
    }

    public function saveOrder(Request $request)
    {
      if (!$request->rules) {
        notify()->error('شما باید قوانین و شرایط خرید را مطالعه و بپذیرید.', 'خطا!');
        return redirect()->back();
      }
      $cart = Cart::where('user_id', Auth::user()->id)->get();
      dd($request->all());
    }
}
