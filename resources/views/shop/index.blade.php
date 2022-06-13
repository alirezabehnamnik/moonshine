@extends('layouts.shop')

@section('content')

<!-- Slider -->
<div class="container" style="margin-top: 50px;">
  <div class="row">
    <div id="slider" class="owl-carousel owl-theme">
      <div class="item"> <img src="{{asset('img/s1.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/s2.jpg')}}"> </div>
      <div class="item"> <img src="{{asset('img/s3.jpg')}}"> </div>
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

        <div class="item">
          <div class="col-lg-12">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/house.jpg');background-position:center;">
              <div class="blury text-center">
                <h5> خانه - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 50,000 تومان </a>
              </div>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="col-lg-12">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/horse.jpg');background-position:left;">
              <div class="blury text-center">
                <span class="off">
                  -20%
                </span>
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-pred" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
        </div>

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

          <!-- Search text box -->
          <div class="input-wrapper">
            <input type="text" placeholder=" ">
            <label for="search"> <i class="fas fa-magnifying-glass" aria-hidden="true"></i> جستجو </label>
          </div>

          <hr class="v2">

          <!-- Price range -->
          <div class="selector">
              <div class="price-slider">
                  <div id="slider-range" class="ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content">
                      <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                      <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span><span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                  </div>
                  <span id="min-price" data-currency="€" class="slider-price">0</span> <span class="seperator">-</span> <span id="max-price" data-currency="€" data-max="3500"  class="slider-price">3500 +</span>
              </div>
          </div>
          
        </div>
      </div>
      <div class="col-lg-9">
        <div class="main-title">
          <span> <i class="fas fa-shopping-basket" aria-hidden="true"></i> محصولات </span>
          <div class="view-controll">
            <i class="fas fa-align-left"></i> مرتب سازی:
            <select class="" name="">
              <option value=""> جدیدترین </option>
              <option value=""> ارزان‌ترین </option>
              <option value=""> گران‌ترین </option>
            </select>
          </div>
        </div>
        <hr>
        <br>
        <div class="row">
          <div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/horse.jpg');background-position:left;">
              <div class="blury text-center">
                <span class="off">
                  -20%
                </span>
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-pred" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/house.jpg');background-position:left;">
              <div class="blury text-center">
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/horse.jpg');background-position:left;">
              <div class="blury text-center">
                <span class="off">
                  -20%
                </span>
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-pred" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/house.jpg');background-position:left;">
              <div class="blury text-center">
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div><div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/house.jpg');background-position:left;">
              <div class="blury text-center">
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div><div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/house.jpg');background-position:left;">
              <div class="blury text-center">
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/house.jpg');background-position:left;">
              <div class="blury text-center">
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="mostSelling" style="background-image:url('/img/thumbnails/horse.jpg');background-position:left;">
              <div class="blury text-center">
                <h5> اسب - معمولی </h5>
                <small> توضیحات محصول در این قسمت قرار میگیرد </small>
                <a href="#" class="btn btn-custom btn-green" style="margin-top:20px;"> 30,000 تومان </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

@endsection
