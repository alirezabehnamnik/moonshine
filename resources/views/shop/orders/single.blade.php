@extends('layouts.minimal')
@section('content')

<div class="col-12">
  <div class="login-navbar shadow-sm">
    <a href="{{route('home')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="خانه"> <i class="fas fa-home" aria-hidden="true"></i> </a>
    <a href="{{route('shop')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </a>

    <a href="{{ url()->previous() }}" style="color: #9f9f9f;margin-left: 10px;float:left;" data-bs-toggle="tooltip" data-bs-placement="right" title="بازگشت"> <i class="fas fa-chevron-left" aria-hidden="true"></i> </a>
  </div>
  <div class="login-form shadow-sm mt-2">
    <div class="row">
      <div class="col-12">
        <h3> <i class="fas fa-receipt" aria-hidden="true"></i> اطلاعات پرداخت: </h3>
        <hr>
        <div style="display: flex;justify-content: space-between;">
          <span> <i class="fas fa-hashtag" aria-hidden="true"></i> شناسه پرداخت: {{$data->order_id}} </span>
          <span> <i class="fas fa-coins" aria-hidden="true"></i> مبلغ پرداخت شده: {{number_format($data->price)}} تومان </span>
          <span>
                  <i class="fas fa-circle-dot" aria-hidden="true"></i> وضعیت:
                  @if ($data->status == 1)
                    <span class="text-warning"> درحال بررسی </span>
                  @elseif ($data->status == 2)
                    <span class="text-success"> انجام شده </span>
                  @elseif ($data->status == 3)
                    <span class="text-danger"> لغو شده </span>
                  @endif
          </span>
        </div>
        <hr class="v2">
        <span> <i class="fas fa-comment" aria-hidden="true"></i> توضیحات: @if ($data->details) <p> {{$data->details}} </p> @else - @endif </span>
      </div>
    </div>
    <br />
    <br />
    <h3> <i class="fas fa-border-all" aria-hidden="true"></i> کالا ها: </h3>
    <hr>
    <div class="main-box">
      <div class="row">
        <div class="col item"> تصویر </div>
        <div class="col item"> نام کالا </div>
        <div class="col item"> توضیحات </div>
        <div class="col item"> قیمت </div>
        <div class="col item"> تعداد </div>
        <div class="col item"> گزینه ها </div>
        <div class="col item"> مجموع قیمت </div>
      </div>
      @foreach ($data->products as $v)
        @php
          if ($data->Product($v['id'])->off) {
            $pp = ($data->Product($v['id'])->price - (($data->Product($v['id'])->price * $data->Product($v['id'])->off) / 100)) * $v['qty'];
          } else {
            $pp = $data->Product($v['id'])->price * $v['qty'];
          }
          if ($v['options']) {
            foreach (json_decode($v['options']) as $f) {
              $pp = $pp + $f->price;
            }
          }
        @endphp
        <div class="row prow">
          <div class="col item"> <img src="{{asset('/img/products/'.$data->Product($v['id'])->image)}}" width="100%" alt="{{$data->Product($v['id'])->name}}" /> </div>
          <div class="col item"> {{$data->Product($v['id'])->name}} </div>
          <div class="col item"> {{$data->Product($v['id'])->details}} </div>
          <div class="col item">
            @if ($data->Product($v['id'])->off)
              {{number_format(($data->Product($v['id'])->price - (($data->Product($v['id'])->price * $data->Product($v['id'])->off) / 100)))}} تومان
            @else
              {{number_format($data->Product($v['id'])->price)}} تومان
            @endif
          </div>
          <div class="col item">
            {{$v['qty']}}
          </div>
          <div class="col item">
            @if ($v['options'])
              @foreach (json_decode($v['options']) as $o)
                {{$data->Option($o->id)->name}}: {{$o->value}} (+{{number_format($o->price)}} تومان) <br />
              @endforeach
            @else
              -
            @endif
          </div>
          <div class="col item"> {{number_format($pp)}} تومان </div>
        </div>
      @endforeach
    </div>
  </div>
</div>


@endsection
