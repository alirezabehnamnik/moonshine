@extends('layouts.shop')

@section('content')

<br>
<br>

<div class="container-fluid mt-6 mb-6">
  <div class="row justify-content-md-center">
    <div class="col-10">
      <form method="POST" action="{{route('addToCart.product')}}" enctype="multipart/form-data" style="display:contents">
        <div class="row">
          @csrf
          <input type="hidden" value="{{$data->id}}" name="product_id">
          <div class="col-9">
            <div class="product-box">
              <div class="row">
                <div class="col-5">
                  <img src="/img/products/{{$data->image}}" width="100%;" alt="">
                </div>
                <div class="col-7">
                  <h2 class="text-center"> {{$data->name}} </h2>
                  <hr class="v2">
                  دسته بندی: {{$data->Category->name}}
                  <br>
                  تگ ها: {{empty($data->tags) ? implode(",",$data->tags) : '-'}}
                  <br>
                  توضیحات:
                  {{ $data->details }}
                  <br>
                  <br>
                  @if (!empty($data->options))

                    <h5 class="text-center"> خصوصیات: </h5>
                    <hr class="v2">
                    @foreach ($data->options as $b => $v)

                      {{-- If it's select  --}}
                      @if ($data->Option($v)['type'] == 'select')
                        <div class="form-group">
                          <label for="selectList"> {{$data->Option($v)['name']}} @if($data->Option($v)['required'] == 1)<span style="color:rgb(253, 116, 116);">(اجباری)</span>@endif </label>
                          <select id="selectList" class="form-control" name="option-{{$v}}[]" @if($data->Option($v)['required'] == 1) required @endif>
                              <option value="0"> هیچکدام </option>
                              @foreach ($data->Option($v)['data'] as $k)
                                <option value="{{$k['value']}}"> {{$k['value']}} (+{{number_format($k['price'])}}) </option>
                              @endforeach
                            </select>
                        </div>
                        <br>
                      @endif

                      {{-- If it's checkbox --}}
                      @if ($data->Option($v)['type'] == 'checkbox')
                        <div class="form-group">
                          <label for="selectList"> {{$data->Option($v)['name']}} @if($data->Option($v)['required'] == 1)<span style="color:rgb(253, 116, 116);">(اجباری)</span>@endif </label>
                          @foreach ($data->Option($v)['data'] as $k)
                            <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="option-{{$v}}[]" value="{{$k['value']}}" id="defaultCheck{{$k['value']}}">
                              <label class="form-check-label" for="defaultCheck{{$k['value']}}">
                                {{$k['value']}} (+{{number_format($k['price'])}})
                              </label>
                            </div>
                          @endforeach
                        </div>
                        <br>
                      @endif

                      {{-- If it's radio --}}
                      @if ($data->Option($v)['type'] == 'radio')
                        <div class="form-group">
                          <label for="selectList"> {{$data->Option($v)['name']}} @if($data->Option($v)['required'] == 1)<span style="color:rgb(253, 116, 116);">(اجباری)</span>@endif </label>
                          <div class="form-check">
                              <input class="form-check-input" type="radio" name="option-{{$v}}[]" id="exampleRadios{{$v}}" value="0" checked>
                              <label class="form-check-label" for="exampleRadios{{$v}}">
                                هیچکدام
                              </label>
                            </div>
                          @foreach ($data->Option($v)['data'] as $k)
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="option-{{$v}}[]" id="exampleRadios{{$k['value']}}" value="{{$k['value']}}">
                              <label class="form-check-label" for="exampleRadios{{$k['value']}}">
                                {{$k['value']}} (+{{number_format($k['price'])}})
                              </label>
                            </div>
                          @endforeach
                        </div>
                        <br>
                      @endif
                    @endforeach
                  @endif
                </div>
              </div>
            </div>
          </div>
          <div class="col-3">
            <div class="main-box pt-4 pb-4 pr-4 pl-4">
              <div class="col-12 mb-3">
                <div class="form-group">
                  <label for="details"> توضیحات: </label>
                  <textarea class="form-control" name="details" id="details" rows="3"></textarea>
                </div>
              </div>
              <div class="col-12 mb-3">
                <div class="form-group">
                  <label for="quantity" class="col-sm-2 col-form-label"> تعداد: </label>
                  <div class="col-sm-12">
                    <input type="number" value="1" class="form-control" name="quantity">
                  </div>
                </div>
              </div>
              <hr class="v2">
              <div class="col-12 mb-3">
                <h4 class="text-center">
                  قیمت:
                  @if ($data->off)
                    {{number_format(($data->price * (100 - $data->off)) / 100)}} تومان
                    <sup> <del class="text-muted"> {{number_format($data->price)}} تومان </del> </sup>
                  @else
                    {{number_format($data->price)}} تومان
                  @endif
                </h4>
              </div>
              <hr class="v2">
              <div class="row">
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-lg btn-danger"> <i class="fas fa-shopping-basket" aria-hidden="true"></i> افزودن به سبد خرید </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<br>
<br>

@endsection
