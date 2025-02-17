<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\CasVipBuyers;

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

    public function orderResponse(Request $request, $id, $status)
    {
      $amount = $request->input('amount', 0);
      $sql = Order::find($id);

      if (!$sql) {
        notify()->preset('error');
        return redirect()->back();
      }

      $update = $sql->update(['status' => $status]);

      if ($status == 2 && $amount > 0) {
        CasVipBuyers::create([
          'tbx_id' => $sql->order_id,
          'amount' => $amount,
          'used' => 0
        ]);
      }

      if ($update) {
        notify()->success('وضعیت سفارش با موفقیت بروزرسانی شد.', 'موفقیت آمیز');
        return redirect()->back();
      }

      notify()->preset('error');
      return redirect()->back();
    }
}
