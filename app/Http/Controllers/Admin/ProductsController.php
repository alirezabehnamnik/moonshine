<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Option;

class ProductsController extends Controller
{
    public function index()
    {
      $data = Product::paginate(20);
      return view('admin.products.index', ['data' => $data]);
    }

    public function add()
    {
      $categories = Category::orderBy('order', 'ASC')->get();
      $options = Option::where('enabled', 1)->get();
      return view('admin.products.add', ['categories' => $categories, 'options' => $options]);
    }

    public function save(Request $request)
    {
      $image = $request->file('image');
      $destinationPath = public_path('/img/producst');
      $image->move($destinationPath, $image->getClientOriginalName());

      if (!$request->off) {
        $request->off = 0;
      }
      if (!$request->is_top) {
        $request->is_top = 0;
      }

      $tags = explode(',', $request->tags);

      $sql = Product::create([
        'name' => $request->name,
        'image' => $image->getClientOriginalName(),
        'details' => $request->details,
        'category_id' => $request->category_id,
        'options' => $request->options,
        'price' => $request->price,
        'tags' => $tags,
        'is_top' => $request->is_top,
        'off' => $request->off,
      ]);
      if ($sql) {
        notify()->success('محصول با موفقیت اضافه شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }
}
