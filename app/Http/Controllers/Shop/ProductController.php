<?php

namespace App\Http\Controllers\shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

use App\Models\Product;
use App\Models\Category;
use App\Models\Option;
use App\Models\Cart;
use App\Models\Order;

class ProductController extends Controller
{
    public function Product($id)
    {
      $data = Product::findOrFail($id);
      return view('shop.product.view', ['data' => $data]);
    }

    public function addToCart(Request $request)
    {
      $options = array();
      if ($request['quantity'] <= 0) {
        notify()->error('تعداد محصول نمی تواند کمتر از 1 باشد!', 'خطا!');
        return redirect()->back();
      }
      $resultArray = array_filter($request->all(), function($key) {
        return strpos($key, 'option-') === 0;
      }, ARRAY_FILTER_USE_KEY);
      if (!empty($resultArray)) {
        foreach ($resultArray as $k => $v) {
          if ($v[0] != 0) {
            $oarr = explode('-',$k);
            $arr = array(
              'id' => $oarr[1],
              'data' => $v
            );
            array_push($options,$arr);
          }
        }
      }
      $sql = Cart::create([
        'user_id' => Auth::user()->id,
        'product_id' => $request->product_id,
        'quantity' => $request->quantity,
        'options' => json_encode($options),
        'details' => $request->details
      ]);
      notify()->success('محصول با موفقیت به سبد خرید اضافه شد.', 'موفقیت آمیز');
      return redirect()->back();
    }
}
