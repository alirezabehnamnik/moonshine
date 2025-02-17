@extends('layouts.admin')
@section('content')
  <div class="row mt-4 mb-4 justify-content-center">
    <div class="col-md-10 col-sm-12">
      <div class="card card-custom">
        <h5 class="card-header"> <i class="fas fa-receipt" aria-hidden="true"></i> اطلاعات پرداخت </h5>
        <div class="card-body">
          <div class="row">
            <div style="display: flex;justify-content: space-between;">
              <span> <i class="fas fa-user" aria-hidden="true"></i> کاربر: {{ $data->User->email }} <b onclick="copyToClipboard(this)" class="text-primary"> {{ $data->User->steam_id }} </b> </span>
              <span> <i class="fas fa-hashtag" aria-hidden="true"></i> شناسه پرداخت: {{ $data->order_id }} </span>
              <span> <i class="fas fa-coins" aria-hidden="true"></i> مبلغ پرداخت شده: {{ number_format($data->price) }} تومان </span>
            </div>
            <hr class="v2">
            <span> <i class="fas fa-comment" aria-hidden="true"></i> توضیحات: @if ($data->details)
                <p> {{ $data->details }} </p>
              @else
                -
              @endif </span>
          </div>
          <br />
          <br />
          <h3> <i class="fas fa-border-all" aria-hidden="true"></i> کالا ها: </h3>
          <hr>
          <div class="main-box p-3">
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
                    $pp = ($data->Product($v['id'])->price - ($data->Product($v['id'])->price * $data->Product($v['id'])->off) / 100) * $v['qty'];
                } else {
                    $pp = $data->Product($v['id'])->price * $v['qty'];
                }
                if ($v['options']) {
                    foreach (json_decode($v['options']) as $d) {
                        foreach ($d->data as $q) {
                            $pp = $pp + $data->OptionPrice($d->id, $q);
                        }
                    }
                }
              @endphp
              <div class="row prow">
                <div class="col item"> <img src="{{ asset('/img/products/' . $data->Product($v['id'])->image) }}" width="100%" alt="{{ $data->Product($v['id'])->name }}" /> </div>
                <div class="col item"> {{ $data->Product($v['id'])->name }} </div>
                <div class="col item"> {{ $data->Product($v['id'])->details }} </div>
                <div class="col item">
                  @if ($data->Product($v['id'])->off)
                    {{ number_format($data->Product($v['id'])->price - ($data->Product($v['id'])->price * $data->Product($v['id'])->off) / 100) }} تومان
                  @else
                    {{ number_format($data->Product($v['id'])->price) }} تومان
                  @endif
                </div>
                <div class="col item">
                  {{ $v['qty'] }}
                </div>
                <div class="col item">
                  @if ($v['options'])
                    @foreach (json_decode($v['options']) as $k)
                      {{ $data->Option($k->id)->name }}:
                      @foreach ($k->data as $f)
                        {{ $f }} (+{{ number_format($data->OptionPrice($k->id, $f)) }}) @if (!$loop->last)
                          ,
                        @endif
                      @endforeach
                      @if (!$loop->last)
                        <hr>
                      @endif
                    @endforeach
                  @else
                    -
                  @endif
                </div>
                <div class="col item"> {{ number_format($pp) }} تومان </div>
              </div>
            @endforeach
          </div>
          <hr class="v2">
          <div class="row">
            <div class="col-2">
              وضعیت: {!! $data->Status($data->status) !!}
            </div>
            <div class="col-10 text-end">
              @if ($data->status == 1)
                <form action="{{ route('admin.order.response', ['id' => $data->id, 'status' => 2]) }}" method="POST" class="d-inline">
                  @csrf
                  <input type="number" value="0" name="amount" min="0" class="form-control d-inline w-auto">
                  <button type="submit" class="btn btn-success">انجام شده</button>
                </form>
                <form action="{{ route('admin.order.response', ['id' => $data->id, 'status' => 3]) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-danger">لغو سفارش</button>
                </form>
              @else
                <form action="{{ route('admin.order.response', ['id' => $data->id, 'status' => 1]) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-warning">درحال بررسی</button>
                </form>
              @endif
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
