<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;

class OrdersController extends Controller
{
    public function index()
    {
      $data = Order::paginate(20);
      return view('admin.orders.index', ['data' => $data]);
    }

    public function show($id)
    {
      $data = Order::find($id);
      return view('admin.orders.single', ['data' => $data]);
    }

    public function orderResponse($id,$status)
    {
      $sql = Order::find($id)->update(['status' => $status]);
      if ($sql) {
        notify()->success('وضعیت سفارش با موفقیت بروزرسانی شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }
}
