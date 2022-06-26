<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Option;

class HomeController extends Controller
{

    public function index()
    {
        $mostSelling = Product::where('is_top', 1)->get();
        return view('home', ['mostSelling' => $mostSelling]);
    }
}
