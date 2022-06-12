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
      <h2> <span> پرفروش ترین محصولات </span> </h2>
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
          <input type="text" name="" value="" placeholder="جستجو">
        </div>
      </div>
      <div class="col-lg-9">
        <div class="main-title">
          <span> پرفروش ترین محصولات </span>
          <div class="view-controll">
            مرتب سازی:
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
