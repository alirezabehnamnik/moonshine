<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

class UsersController extends Controller
{
    public function index()
    {
      $data = User::paginate(20);
      return view('admin.users.index', ['data' => $data]);
    }

    public function edit($id)
    {
      $data = User::findOrFail($id);
      return view('admin.users.edit', ['data' => $data]);
    }

    public function saveEdit(Request $request, $id)
    {
      unset($request['_token']);
      $sql = User::findOrFail($id);
      $sql->update($request->all());
      if ($sql) {
        notify()->success('اطلاعات کاربر با موفقیت بروزرسانی شد.', 'موقیت آمیز.');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }

    public function banUnban($id)
    {
      $sql = User::findOrFail($id);
      if ($sql->enabled == 1) {
        $msg = 'کاربر باموفقیت از وبسایت بن شد.';
        $enabled = 0;
      } elseif ($sql->enabled == 0) {
        $msg = 'کاربر باموفقیت از وبسایت آنبن شد.';
        $enabled = 1;
      }
      $sql = $sql->update(['enabled' => $enabled]);
      if ($sql) {
        notify()->success($msg, 'موقیت آمیز.');
        return redirect()->back();
      }
      notify()->preset('error');
      return redirect()->back();
    }
}
