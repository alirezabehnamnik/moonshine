<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;

class IndexController extends Controller
{
    public function index()
    {
      $maxUsers = User::count();
      $todayUsers = User::whereDay('created_at', Carbon::today())->count();

      $maxTrans = Transaction::count();

      return view('admin.index');
    }
}
