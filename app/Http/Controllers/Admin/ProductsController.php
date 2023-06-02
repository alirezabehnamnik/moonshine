<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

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
      $options = Option::get();
      return view('admin.products.add', ['categories' => $categories, 'options' => $options]);
    }

    public function save(Request $request)
    {
      $image = $request->file('image');
      $fileName = uniqid().Carbon::today()->format('Y-m-d').".".$image->getClientOriginalExtension();
      $destinationPath = public_path('/img/products');
      $image->move($destinationPath, $fileName);

      if (!$request->off) {
        $request->off = 0;
      }
      if (!$request->is_top) {
        $request->is_top = 0;
      }

      $tags = explode(',', $request->tags);

      $sql = Product::create([
        'name' => $request->name,
        'image' => $fileName,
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

    public function edit($id)
    {
      $data = Product::find($id);
      $categories = Category::orderBy('order', 'ASC')->get();
      $options = Option::get();
      return view('admin.products.edit', ['data' => $data, 'categories' => $categories, 'options' => $options]);
    }

    public function saveEdit(Request $request, $id)
    {
      $product = Product::find($id);

      unset($request['_token']);

      if (!$request->off) {
        $request['off'] = 0;
      }

      if (!$request->is_top) {
        $request['is_top'] = 0;
      }

      if (!$request->enabled) {
        $request['enabled'] = 0;
      }

      $request['tags'] = explode(',', substr_replace($request->tags ,"", -1));

      if ($request->image2) {
        $image = $request->file('image2');
        $fileName = uniqid().Carbon::today()->format('Y-m-d').".".$image->getClientOriginalExtension();
        $destinationPath = public_path('/img/products');
        $image->move($destinationPath, $fileName);
        $request['image'] = $fileName;
      }

      $sql = $product->update($request->except('image2'));
      if ($sql) {
        notify()->success('محصول با موفقیت ویرایش شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function delete($id)
    {
      $sql = Product::find($id)->delete();
      if ($sql) {
        notify()->success('محصول با موفقیت حذف شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function cindex()
    {
      $data = Category::orderBy('order', 'ASC')->paginate(20);
      return view('admin.products.categories.index', ['data' => $data]);
    }

    public function cadd()
    {
      return view('admin.products.categories.add');
    }

    public function csave(Request $request)
    {
      $sql = Category::create([
        'name' => $request->name,
        'order' => $request->order
      ]);
      if ($sql) {
        notify()->success('دسته بندی با موفقیت افزوده شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function cedit($id)
    {
      $data = Category::find($id);
      return view('admin.products.categories.edit', ['data' => $data]);
    }

    public function csaveEdit(Request $request, $id)
    {
      unset($request['_token']);

      $sql = Category::find($id)->update($request->all());
      if ($sql) {
        notify()->success('دسته بندی با موفقیت ویرایش شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function cdelete($id)
    {
      $sql = Category::find($id)->delete();
      if ($sql) {
        notify()->success('دسته بندی با موفقیت حذف شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function oindex()
    {
      $data = Option::paginate(20);
      return view('admin.products.options.index', ['data' => $data]);
    }

    public function oadd()
    {
      return view('admin.products.options.add');
    }

    public function osave(Request $request)
    {
      $request['value'] = explode(',', $request['value']);
      $request['price'] = explode(',', $request['price']);

      if (!$request['required']) {
        $request['required'] = 0;
      }

      $sql = Option::create([
        'name' => $request->name,
        'type' => $request->type,
        'required' => $request->required,
        'value' => $request->value,
        'price' => $request->price
      ]);

      if ($sql) {
        notify()->success('خصوصیات با موفقیت افزوده شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function oedit($id)
    {
      $data = Option::find($id);
      return view('admin.products.options.edit', ['data' => $data]);
    }

    public function osaveEdit(Request $request, $id)
    {
      unset($request['_token']);
      if (!$request['required']) {
        $request['required'] = 0;
      }

      $request['value'] = explode(',', $request['value']);
      $request['price'] = explode(',', $request['price']);
      $sql = Option::find($id)->update($request->all());
      if ($sql) {
        notify()->success('خصوصیات با موفقیت ویرایش شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function odelete($id)
    {
      $sql = Option::find($id)->delete();
      if ($sql) {
        notify()->success('خصوصیات با موفقیت حذف شد.', 'موفقیت آمیز');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }
}
