@extends('layouts.admin')

@section('content')

<div class="row">
  <div class="top-bar">
    <i class="fas fa-list" aria-hidden="true"></i> محصولات
  </div>
  <hr>
  <div class="col-12">
    <div class="row">
      <div class="col-12">
        <a href="{{route('add.product')}}" class="btn btn-primary"> <i class="fas fa-plus" aria-hidden="true"></i> افزودن محصول </a>
      </div>
    </div>
    <br>
    <div class="row">
      <div class="col-12">
        <table class="table text-center table-bordered table-dark table-dark-custom table-responsive table-stripped table-hover">
          <thead>
            <th> شماره سفارش </th>
            <th> کاربر </th>
            <th> محصولات </th>
            <th> قیمت </th>
            <th> وضعیت </th>
            <th> عملیات </th>
          </thead>
          <tbody>
            @foreach ($data as $v)
              <tr>
                <td> {{$v->order_id}} </td>
                <td> {{$v->User->email}} </td>
                <td>
                     @foreach ($v->products as $k)
                      {{$v->Product($k['id'])->name}}@if (!$loop->last),@endif
                     @endforeach
                </td>
                <td> {{number_format($v->price)}} تومان </td>
                <td> {!! $v->Status($v->status) !!} </td>
                <td>
                     <a class="btn btn-primary" href="{{route('admin.show.order', ['id' => $v->id])}}"> <i class="fas fa-eye" aria-hidden="true"></i> جزئیات </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{$data->links()}}

  </div>
</div>

@endsection
