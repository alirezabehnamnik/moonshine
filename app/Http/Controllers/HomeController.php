<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


use App\Models\Product;
use App\Models\Category;
use App\Models\Option;
use App\Models\User;

class HomeController extends Controller
{

    public function index()
    {
        $mostSelling = Product::where('enabled', 1)->where('is_top', 1)->get();
        return view('home', ['mostSelling' => $mostSelling]);
    }

    public function profile()
    {
      return view('auth.profile');
    }

    public function updateProfile(Request $request)
    {
      $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'family' => ['required', 'string', 'max:255'],
        'steam_id' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255'],
      ]);

      if ($request->new_password) {
        $validated = $request->validate([
          'new_password' => ['string', 'min:8'],
        ]);
        $request['password'] = Hash::make($request['new_password']);
      }
      $sql = User::find(Auth::user()->id)->update($request->all());
      if ($sql) {
        notify()->success('اطلاعات کاربری شما با موقیت ویرایش شد.', 'موقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }
}
