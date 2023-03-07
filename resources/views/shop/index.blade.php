@extends('layouts.shop')

@section('content')
<!-- Slider -->
<div class="container" style="margin-top: 50px;">
  <div class="row">
    <div id="slider" class="owl-carousel owl-theme">
      <div class="item"> <img src="{{asset('img/slider/1.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/slider/2.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/slider/3.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/slider/5.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/slider/6.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/slider/7.jpg')}}"> </div>
    </div>
  </div>
</div>

<div class="main">
  <div class="container-fluid">
    <!-- Most selling products -->
    <div class="section-title">
      <h4> <span> <i class="fas fa-star" aria-hidden="true"></i> پرفروش ترین محصولات </span> </h4>
    </div>
    <hr class="v2">
    <br>
    <div class="row">
      <div id="mostSelling" class="owl-carousel owl-theme">
        @foreach ($mostSelling as $v)
          <div class="item">
            <div class="col-lg-12">
              <div class="mostSelling" style="background-image:url('/img/products/{{$v->image}}');background-position:center;">
                <div class="blury text-center">
                  @if ($v->off)
                    <span class="off">
                      -{{$v->off}}%
                    </span>
                  @endif
                  <h5> {{$v->name}} </h5>
                  <small> {{$v->details}} </small>
                  <hr>
                  <div class="row">
                    <div class="col-12 fab-row">
                      <span>
                        @if ($v->off)
                          <del> {{number_format($v->price)}} تومان </del>
                          <br />
                          {{number_format($v->price - (($v->price * $v->off) / 100))}} تومان
                        @else
                          {{number_format($v->price)}} تومان
                        @endif
                      </span>
                      <button class="btn fabutton btn-green showModal" data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="{{$v->id}}" data-image="/img/products/{{$v->image}}">
                        <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <br>
  <br>
  <br>

  <div class="container-fluid products">
    <img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index: -1;right: 0;" alt="">
    <div class="row">
      <div class="col-lg-3">
        <div class="sidebar">
          <form action="{{route('shop')}}" id="searchForm" method="GET">

            <!-- Search text box -->
            <i class="fas fa-pencil" aria-hidden="true"></i> نام محصول:
            <div class="input-wrapper">
              <input type="text" id="name" value="{{request()->get('name')}}" name="name" placeholder=" ">
              <label for="search"> <i class="fas fa-magnifying-glass" aria-hidden="true"></i> جستجو </label>
            </div>

            <hr class="v2">

            <!-- Price range -->
            <p> <i class="fas fa-dollar" aria-hidden="true"></i> قیمت: </p>
            <div class="range-slider">
              <input id="pr1" name="pr1" value="{{request()->get('pr1') ? request()->get('pr1') : '0'}}" min="0" max="500000" step="10000" type="range">
              <input id="pr2" name="pr2" value="{{request()->get('pr2') ? request()->get('pr2') : '500000'}}" min="0" max="500000" step="10000" type="range">
              <span class="rangeValues"></span>
            </div>

            <hr class="v2">

            <!-- Category -->
            <div class="view-controll">
              <p> <i class="fas fa-align-left"></i> دسته بندی: </p>
              <div class="custom-checkbox" role="group" aria-label="Basic checkbox toggle button group">
                @php
                  if (request()->get('category')) {
                    $cat = request()->get('category');
                  } else {
                    $cat = [];
                  }
                @endphp
                @foreach ($categories as $v)
                  <input name="category[]" value="{{$v->id}}" name="category" type="checkbox" class="btn-check categorySearch" id="category{{$v->id}}" {{in_array($v->id,$cat) ? 'checked' : ''}}>
                  <label class="btn btn-outline-primary" for="category{{$v->id}}"> {{$v->name}} </label>
                @endforeach
              </div>
            </div>

            <hr class="v2">

            <button type="submit" class="btn btn-custom btn-pred" style="width: 100%;"> اعمال </button>

        </div>
      </div>
      <div class="col-lg-9">
        <div class="main-title">
          <span> <i class="fas fa-shopping-basket" aria-hidden="true"></i> محصولات </span>
          <div class="view-controll">
            <i class="fas fa-align-left"></i> مرتب سازی:
            <select name="sort" id="sort" onchange="sortProducts(this)">
              <option value="newest" {{request()->get('sort') == 'newest' ? 'selected' : ''}}> جدیدترین </option>
              <option value="cheapest" {{request()->get('sort') == 'cheapest' ? 'selected' : ''}}> ارزان‌ترین </option>
              <option value="expensive" {{request()->get('sort') == 'expensive' ? 'selected' : ''}}> گران‌ترین </option>
            </select>

          </div>
        </div>
        <hr>
        <br>
        <div class="row">
          @foreach ($products as $v)
            <div class="col-md-4 col-sm-6">
              <div class="mostSelling" style="background-image:url('/img/products/{{$v->image}}');background-position:center;">
                <div class="blury text-center">
                  @if ($v->off == 1)
                    <span class="off">
                      -{{$v->off}}%
                    </span>
                  @endif
                  <h5> {{$v->name}} </h5>
                  <small> {{$v->details}} </small>
                  <hr>
                  <div class="row">
                    <div class="col-12 fab-row">
                      <span>
                        @if ($v->off)
                          <del> {{number_format($v->price)}} تومان </del>
                          <br />
                          {{number_format($v->price - (($v->price * $v->off) / 100))}} تومان
                        @else
                          {{number_format($v->price)}} تومان
                        @endif
                      </span>
                      <a href="{{route('view.product', ['id' => $v->id, 'name' => $v->name])}}" class="btn fabutton btn-green">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

</div>

<br>
<br>
<br>

<script type="text/javascript">
  function sortProducts(e) {
    let searchForm = $('#searchForm');
    searchForm.submit();
  }
</script>

@endsection
