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
    public function index(Request $request)
    {
      if ($request->all()) {
        if ($request->sort == 'cheapest') {
          $products = Product::whereBetween('price', [$request->pr1, $request->pr2])->orderBy('price', 'ASC');
        } elseif ($request->sort == 'expensive') {
          $products = Product::whereBetween('price', [$request->pr1, $request->pr2])->orderBy('price', 'DESC');
        } else {
          $products = Product::whereBetween('price', [$request->pr1, $request->pr2]);
        }

        if ($request->name) {
          $products = $products->where('name', 'like', '%'.$request->name.'%');
        }

        if ($request->category) {
          $products = $products->whereIn('category_id', $request->category);
        }

        $products = $products->get();
      } else {
        $products = Product::get();
      }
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

      return view('shop.index', ['products' => $products, 'mostSelling' => $mostSelling, 'categories' => $categories]);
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

    public function updateCart()
    {
      $data = Cart::find(request()->get('id'))->update(['quantity' => request()->get('qty')]);
      notify()->success('تعداد با موقیت بروزرسانی شد.', 'موفقیت آمیز');
      return response()->json(['success' => 'Done']);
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
