@extends('layouts.minimal')
@section('content')

<div class="col-6">
  <div class="login-navbar shadow-sm">
    <a href="{{route('home')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="خانه"> <i class="fas fa-home" aria-hidden="true"></i> </a>
    <a href="{{route('shop')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </a>
  </div>
  <div class="login-form shadow-sm mt-2">
    <table class="table table-borderless text-center">
      <thead style="border-bottom: 2px solid;">
        <th> شماره سفارش </th>
        <th> قیمت </th>
        <th> وضعیت </th>
        <th> عملیات </th>
      </thead>
      <tbody>
        @foreach ($data as $v)
          <tr>
            <td> {{$v->order_id}} </td>
            <td> {{number_format($v->price)}} تومان </td>
            <td>
                  @if ($v->status == 1)
                    <span class="text-warning"> درحال بررسی </span>
                  @elseif ($v->status == 2)
                    <span class="text-success"> انجام شده </span>
                  @elseif ($v->status == 3)
                    <span class="text-danger"> لغو شده </span>
                  @endif
            </td>
            <td> <a href="{{route('show.order', ['id' => $v->id])}}" data-bs-toggle="tooltip" data-bs-placement="top" title="نمایش جزئیات" class="btn btn-primary" name="button"> <i class="fas fa-eye" aria-hidden="true"></i> </a> </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{$data->links()}}
  </div>
</div>

@endsection
