@extends('layouts.shop')

@section('content')

<div class="container-fluid mt-4">
  <div class="row justify-content-md-center">
    <div class="col-10">
      <div class="row">
        <div class="col-9">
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
            @php
              $price = 0;
            @endphp
            @foreach ($data as $v)
              @php
                if ($v->Product->off) {
                  $pp = ($v->Product->price - (($v->Product->price * $v->Product->off) / 100)) * $v->quantity;
                } else {
                  $pp = $v->Product->price * $v->quantity;
                }
                if ($v->options) {
                  foreach (json_decode($v->options) as $d) {
                    foreach ($d->data as $q) {
                     $pp = $pp + $v->OptionPrice($d->id,$q);
                    }
                  }
                }
                $price = $price + $pp;
              @endphp
              <div class="row prow">
                <div class="col item"> <img src="{{asset('/img/products/'.$v->Product->image)}}" width="100%" alt="{{$v->Product->name}}" /> </div>
                <div class="col item"> {{$v->Product->name}} </div>
                <div class="col item"> {{$v->Product->details}} </div>
                <div class="col item">
                  @if ($v->Product->off)
                    {{number_format(($v->Product->price - (($v->Product->price * $v->Product->off) / 100)))}} تومان
                  @else
                    {{number_format($v->Product->price)}} تومان
                  @endif
                </div>
                <div class="col item">
                  <input type="number" min="1" max="10" name="quantity" id="quantity" class="form-control" value="{{$v->quantity}}" onchange="updateQuantity(this,{{$v->id}})">
                  <span id="q-error"></span>
                </div>
                <div class="col item">
                  @if ($v->options)
                    @foreach (json_decode($v->options) as $k)
                      {{$v->Option($k->id)->name}}:
                      @foreach ($k->data as $f)
                        {{$f}} (+{{number_format($v->OptionPrice($k->id,$f))}}) @if (!$loop->last), @endif
                      @endforeach
                      @if (!$loop->last) <hr> @endif
                    @endforeach
                  @else
                    -
                  @endif
                </div>
                <div class="col item"> {{number_format($pp)}} تومان </div>
                <div class="remove text-danger">
                  <a href="{{route('remove.cart', ['id' => $v->id])}}"> <i class="fas fa-times" aria-hidden="true"></i> </a>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="col-3">
          <div class="main-box">
            <form action="{{route('save.order')}}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="details"> <i class="fas fa-list-check" aria-hidden="true"></i> توضیحات: </label>
                <textarea name="details" rows="6" class="form-control"></textarea>
              </div>
              <div class="mb-3">
                  <span> <i class="fas fa-credit-card" aria-hidden="true"></i> درگاه پرداخت: </span>

                  <br />

                  <input type="radio" class="form-check-input" name="gateway" value="zarinpal" id="gateway2" checked>
                  <label class="form-check-label" for="gateway2"> زرین پال </label>

                  <input type="radio" class="form-check-input" name="gateway" value="idpay" id="gateway1">
                  <label class="form-check-label" for="gateway1"> آی دی پی </label>

              </div>
              <div class="mb-3 form-check form-check-inline">
                <input type="checkbox" name="rules" value="1" class="form-check-input" id="rules">
                <label class="form-check-label" for="rules">
                  <a href="#"> شرایط و قوانین </a> خرید را می پذیرم.
                </label>
              </div>
              <hr class="v2">
              <div class="row">
                <div class="col-12 text-warning mb-3">
                  مجموع قیمت: {{number_format($price)}} تومان
                </div>
                <div class="col-12 text-center">
                  <button type="submit" class="btn btn-success"> <i class="fas fa-shopping-basket" aria-hidden="true"></i> تسویه حساب </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  function updateQuantity(e,id) {
    if (e.value < 1) {
      $(e).next().html('تعداد نمی تواند کمتر از 1 باشد!');
      $(e).next().addClass('text-danger');
      return;
    }
    if (e.value > 10) {
      $(e).next().html('تعداد نمی تواند بیشتر از 10 باشد!');
      $(e).next().addClass('text-danger');
      return;
    }
    $.ajax({
      url: "cart/update",
      type:"GET",
      data:{
        id:id,
        qty:e.value,
      },
      success:function(res){
        location.reload();
      },
      error: function(err) {
        $('q-error').html('تعداد نمی تواند کمتر از 0 باشد!');
        $('q-error').addClass('text-danger');
        if (err.status == 401) {
          window.location.replace("/login");
        }
       }
     });
  }
</script>
@endsection
