<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class IndexController extends Controller
{
    public function index()
    {
      $maxUsers = User::count();
      $todayUsers = User::whereDay('created_at', Carbon::today())->count();

      $maxOrders = Order::count();
      $todayOrders = Order::whereDay('created_at', Carbon::today())->where('status', 1)->count();


      return view('admin.index', [
        'maxUsers' => $maxUsers,
        'todayUsers' => $todayUsers,
        'maxOrders' => $maxOrders,
        'todayOrders' => $todayOrders,
      ]);
    }
}
