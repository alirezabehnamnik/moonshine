<?php

namespace App\Http\Controllers\Shop;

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

use GuzzleHttp\Exception\RequestException;
use Zarinpal\Zarinpal;

class IndexController extends Controller
{
    public function index(Request $request)
    {
      if ($request->all()) {
        if ($request->sort == 'cheapest') {
          $products = Product::where('enabled', 1)->whereBetween('price', [$request->pr1, $request->pr2])->orderBy('price', 'ASC');
        } elseif ($request->sort == 'expensive') {
          $products = Product::where('enabled', 1)->whereBetween('price', [$request->pr1, $request->pr2])->orderBy('price', 'DESC');
        } else {
          $products = Product::where('enabled', 1)->whereBetween('price', [$request->pr1, $request->pr2]);
        }

        if ($request->name) {
          $products = $products->where('name', 'like', '%'.$request->name.'%');
        }

        if ($request->category) {
          $products = $products->whereIn('category_id', $request->category);
        }

        $products = $products->get();
      } else {
        $products = Product::where('enabled', 1)->get();
      }
      $mostSelling = Product::where('enabled', 1)->where('is_top', 1)->get();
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
      if (!is_null($product->options)) {
        $options = Option::whereIn('id', $product->options)->get();
      } else {
        $options = array();
      }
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
            if ($options[$i]) {
              $data = Option::find($options[$i]['id']);
              $price = 0;
              foreach (explode(',',$options[$i]['value']) as $val) {
                $key = array_search($val,$data->value);
                $price += $data->price[$key];
              }
              $options[$i]['price'] = $price;
            }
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

    public function saveOrder(Request $request, Zarinpal $zarinpal)
    {
      if (!$request->rules) {
        notify()->error('شما باید قوانین و شرایط خرید را مطالعه و بپذیرید.', 'خطا!');
        return redirect()->back();
      }
      $cart = Cart::where('user_id', Auth::user()->id)->get();
      $order_id = Str::random(20);
      $price = 0;
      $products = array();
      foreach ($cart as $v) {
        if ($v->quantity < 1) {
          notify()->error('تعداد محصول نمی تواند کمتر از 1 باشد!', 'خطا!');
          return redirect()->back();
        }
        if ($v->Product->off) {
          $pp = ($v->Product->price - (($v->Product->price * $v->Product->off) / 100)) * $v->quantity;
        } else {
          $pp = $v->Product->price * $v->quantity;
        }
        if ($v->options) {
          foreach (json_decode($v->options) as $d) {
            foreach ($d->data as $q) {
              $pp = $pp + $v->OptionPrice($d->id,$q);
            }
          }
        }
        $price = $price + $pp;
        $pr = [
          'id' => $v->product_id,
          'qty' => $v->quantity,
          'options' => $v->options,
          'price' => $v->Product->price,
          'off' => $v->Product->off,
        ];
        array_push($products,$pr);
      }
      if ($request->gateway == 'idpay') {
        $response = Http::withHeaders([
        'X-API-KEY' => '53890425-19e3-4ad3-95d1-734ec2618e31',
        ])->post('https://api.idpay.ir/v1.1/payment', [
          'order_id' => $order_id,
          'amount' => $price * 10,
          'callback' => 'http://moonshinerp.ir/shop/order/callback',
        ]);
        if ($response->successful()) {
          $sql = Order::create([
            'order_id' => $order_id,
            'user_id' => Auth::user()->id,
            'products' => $products,
            'price' => $price,
            'details' => $request->details,
            'status' => 0,
          ]);
          return redirect($response->json('link'));
        } elseif ($response->json('error_message')) {
          notify()->error($response->json('error_message'),'خطا!');
          return redirect()->back();
        }
      } elseif ($request->gateway == 'zarinpal') {
        $payment = [
            'callback_url' => route('zarin.callback'), // Required
            'amount'       => $price*10,                    // Required
            'description'  => 'a short description',   // Required
        ];
        $response = $zarinpal->request($payment);
        $code = $response['data']['code'];
        $message = $zarinpal->getCodeMessage($code);
        if($code === 100) {
          $authority = $response['data']['authority'];
          $sql = Order::create([
            'order_id' => $order_id,
            'user_id' => Auth::user()->id,
            'products' => $products,
            'price' => $price,
            'details' => $request->details,
            'authority' => $authority,
            'status' => 0,
          ]);
          return $zarinpal->redirect($authority);
        }
        notify()->error("${code}: ${message}",'خطا!');
        return redirect()->back();
      }
    }

    public function zarinCallBack(Request $request, Zarinpal $zarinpal)
    {
      $order = Order::where('authority', $request->Authority)->first();
      if ($request->Status == 'OK') {
        $price = $order->price;
        $payment = [
            'authority' => $request->Authority,
            'amount'    => $price*10
        ];
        $response = $zarinpal->verify($payment);
        $code = $response['data']['code'];
        $message = $zarinpal->getCodeMessage($code);
        if($code === 100) {
            $order->update(['status' => 1]);
            $cart = Cart::where('user_id', Auth::user()->id)->delete();
            notify()->success('پرداخت با موقیت انجام شد.', 'موقیت آمیز');
        } else {
          $order->delete();
          notify()->error("${code}: ${message}", 'خطا!');
        }
        return redirect('shop/order');
      } else {
        $order->delete();
        notify()->error('خطایی در پرداخت رخ داده است! لطفا مجددا تلاش کنید.', 'خطا!');
        return redirect('shop/order');
      }
    }

    public function callBack()
    {
      $req = request();
      if ($req->get('status') != 100 || $req->get('status') != 200) {
        switch ($req->get('status')) {
          case 1:
            $msg = 'پرداخت انجام نشده است!';
            break;
          case 2:
            $msg = 'پرداخت ناموفق بوده است';
            break;
          case 3:
            $msg = 'پرداخت ناموفق بوده است';
            break;
          case 4:
            $msg = 'بلوکه شده';
            break;
          case 5:
            $msg = 'برگشت به پرداخت کننده';
            break;
          case 6:
            $msg = 'برگشت خورده سیستمی';
            break;
          case 7:
            $msg = 'انصراف از پرداخت';
            break;
          case 8:
            $msg = 'به درگاه پرداخت منتقل شد';
            break;
          case 10:
            $msg = 'در انتظار تایید پرداخت';
            break;
          default:
            $msg = 'خطایی رخ داده است. لطفا مجددا تلاش کنید.';
          break;
        }
        $sql = Order::where('order_id', $req->get('order_id'))->delete();
        notify()->error($msg, 'خطا!');
        return redirect('shop/order');
      }
      $order = Order::where('order_id', $req->get('order_id'))->update([
        'status' => 1,
      ]);
      $cart = Cart::where('user_id', Auth::user()->id)->delete();
      notify()->success('پرداخت با موقیت انجام شد.', 'موقیت آمیز');
      return reidrect('/shop');
    }

    public function showOrders()
    {
      $data = Order::where('user_id', Auth::user()->id)->whereIn('status', [1,2,3])->paginate(20);
      return view('shop.orders.index', ['data' => $data]);
    }

    public function showOrder($id)
    {
      $data = Order::findOrFail($id);
      return view('shop.orders.single', ['data' => $data]);
    }

}
