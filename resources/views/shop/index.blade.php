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
          <form method="POST" action="{{ route('search') }}">
            @csrf
            <!-- Search text box -->
            <i class="fas fa-pencil" aria-hidden="true"></i> نام محصول:
            <div class="input-wrapper">
              <input type="text" name="name" placeholder=" ">
              <label for="search"> <i class="fas fa-magnifying-glass" aria-hidden="true"></i> جستجو </label>
            </div>

            <hr class="v2">

            <!-- Price range -->
            <p> <i class="fas fa-dollar" aria-hidden="true"></i> قیمت: </p>
            <div class="range-slider">
              <input name="price-min" value="1000" min="1000" max="50000" step="500" type="range">
              <input name="price-max" value="50000" min="1000" max="50000" step="500" type="range">
              <span class="rangeValues"></span>
            </div>

            <hr class="v2">

            <!-- Category -->
            <div class="view-controll">
              <p> <i class="fas fa-align-left"></i> دسته بندی: </p>
              <div class="custom-checkbox" role="group" aria-label="Basic checkbox toggle button group">
                <input name="category[]" value="horse" type="checkbox" class="btn-check" id="category1" autocomplete="off">
                <label class="btn btn-outline-primary" for="category1"> اسب </label>

                <input name="category[]" value="house" type="checkbox" class="btn-check" id="category2" autocomplete="off">
                <label class="btn btn-outline-primary" for="category2"> خانه </label>

                <input name="category[]" value="coin" type="checkbox" class="btn-check" id="category3" autocomplete="off">
                <label class="btn btn-outline-primary" for="category3"> سکه </label>
              </div>
            </div>

            <hr class="v2">

            <button type="submit" class="btn btn-custom btn-pred" style="width: 100%;"> اعمال </button>

          </form>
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
