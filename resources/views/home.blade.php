@extends('layouts.app')

@section('content')

<!-- Slider -->
<div id="carouselSlider" class="carousel slide" data-bs-touch="true" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{asset('img/s1.jpg')}}" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>First slide label</h5>
        <p>Some representative placeholder content for the first slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="{{asset('img/s2.jpg')}}" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Second slide label</h5>
        <p>Some representative placeholder content for the second slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="{{asset('img/s3.jpg')}}" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Third slide label</h5>
        <p>Some representative placeholder content for the third slide.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<div class="main">
  <!-- Boxes  -->
  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <div class="box">
          <div class="icon">
            <i class="fas fa-shopping-cart" aria-hidden="true"></i>
          </div>
          <br>
          <div class="title">
            <span> فروشگاه </span>
          </div>
          <hr class="v2">
          <span> تست تست تست تست تست تست تست تست تست تست </span>

          <div class="button">
            <a href="#" class="btn btn-custom btn-pred"> مشاهده </a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="box">
          <div class="icon">
            <i class="fas fa-comment-alt" aria-hidden="true"></i>
          </div>
          <br>
          <div class="title">
            <span> انجمن </span>
          </div>
          <hr class="v2">
          <span> تست تست تست تست تست تست تست تست تست تست </span>

          <div class="button">
            <a href="#" class="btn btn-custom btn-pred"> مشاهده </a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="box">
          <div class="icon">
            <i class="fas fa-server" aria-hidden="true"></i>
          </div>
          <br>
          <div class="title">
            <span> سرور </span>
          </div>
          <hr class="v2">
          <span> تست تست تست تست تست تست تست تست تست تست </span>

          <div class="button">
            <a href="#" class="btn btn-custom btn-pred"> مشاهده </a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="box">
          <div class="icon">
            <i class="fab fa-discord" aria-hidden="true"></i>
          </div>
          <br>
          <div class="title">
            <span> دیسکورد </span>
          </div>
          <hr class="v2">
          <span> تست تست تست تست تست تست تست تست تست تست </span>

          <div class="button">
            <a href="#" class="btn btn-custom btn-pred"> مشاهده </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <br>
  <br>

  <!-- Spacer -->
  <div class="container-fluid spacer text-center mt-3 mb-5">
    <div class="blackout"></div>
    <div class="row">
      <div class="col-md-4 info-box">
        <h3> کاربران آنلاین </h3>
        <h4> 1000 </h4>
      </div>
      <div class="col-md-4 info-box">
        <h3> کاربران ثبت نام شده </h3>
        <h4> 1000 </h4>
      </div>
      <div class="col-md-4 info-box">
        <h3> کاربران دیسکورد </h3>
        <h4> 1000 </h4>
      </div>
    </div>
  </div>

  <!-- Best selling -->

  <div class="container">
    <div class="section-title">
      <h2> <span> پرفروش ترین محصولات </span> </h2>
    </div>
    <hr class="v2">
    <br>
    <div class="row">
      <div class="col-md-2">
        <div class="box shop">
          <div class="thumbnail">
            <img src="{{asset('img/thumbnails/house.jpg')}}" width="100%" alt="">
          </div>
          <div class="body">
            <div class="title">
              <span> خانه </span>
            </div>
            <hr class="v2">
            <span> تست تست تست تست تست تست تست تست تست تست </span>

            <div class="price">
              <span style="text-decoration:line-through"> 10,000 تومان </span>
              <br>
              <span style="color: #ff5858;"> 8,000 تومان </span>
            </div>

            <div class="button">
              <a href="#" class="btn btn-custom btn-green" style="padding-right: 40px; padding-left: 40px;"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> خرید </a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="box shop">
          <div class="thumbnail">
            <img src="{{asset('img/thumbnails/house.jpg')}}" width="100%" alt="">
          </div>
          <div class="body">
            <div class="title">
              <span> خانه </span>
            </div>
            <hr class="v2">
            <span> تست تست تست تست تست تست تست تست تست تست </span>

            <div class="price">
              <span style="text-decoration:line-through"> 10,000 تومان </span>
              <br>
              <span style="color: #ff5858;"> 8,000 تومان </span>
            </div>

            <div class="button">
              <a href="#" class="btn btn-custom btn-green" style="padding-right: 40px; padding-left: 40px;"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> خرید </a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="box shop">
          <div class="thumbnail">
            <img src="{{asset('img/thumbnails/house.jpg')}}" width="100%" alt="">
          </div>
          <div class="body">
            <div class="title">
              <span> خانه </span>
            </div>
            <hr class="v2">
            <span> تست تست تست تست تست تست تست تست تست تست </span>

            <div class="price">
              <span style="text-decoration:line-through"> 10,000 تومان </span>
              <br>
              <span style="color: #ff5858;"> 8,000 تومان </span>
            </div>

            <div class="button">
              <a href="#" class="btn btn-custom btn-green" style="padding-right: 40px; padding-left: 40px;"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> خرید </a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="box shop">
          <div class="thumbnail">
            <img src="{{asset('img/thumbnails/house.jpg')}}" width="100%" alt="">
          </div>
          <div class="body">
            <div class="title">
              <span> خانه </span>
            </div>
            <hr class="v2">
            <span> تست تست تست تست تست تست تست تست تست تست </span>

            <div class="price">
              <span style="text-decoration:line-through"> 10,000 تومان </span>
              <br>
              <span style="color: #ff5858;"> 8,000 تومان </span>
            </div>

            <div class="button">
              <a href="#" class="btn btn-custom btn-green" style="padding-right: 40px; padding-left: 40px;"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> خرید </a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="box shop">
          <div class="thumbnail">
            <img src="{{asset('img/thumbnails/house.jpg')}}" width="100%" alt="">
          </div>
          <div class="body">
            <div class="title">
              <span> خانه </span>
            </div>
            <hr class="v2">
            <span> تست تست تست تست تست تست تست تست تست تست </span>

            <div class="price">
              <span style="text-decoration:line-through"> 10,000 تومان </span>
              <br>
              <span style="color: #ff5858;"> 8,000 تومان </span>
            </div>

            <div class="button">
              <a href="#" class="btn btn-custom btn-green" style="padding-right: 40px; padding-left: 40px;"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> خرید </a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="box shop">
          <div class="thumbnail">
            <img src="{{asset('img/thumbnails/house.jpg')}}" width="100%" alt="">
          </div>
          <div class="body">
            <div class="title">
              <span> خانه </span>
            </div>
            <hr class="v2">
            <span> تست تست تست تست تست تست تست تست تست تست </span>

            <div class="price">
              <span style="text-decoration:line-through"> 10,000 تومان </span>
              <br>
              <span style="color: #ff5858;"> 8,000 تومان </span>
            </div>

            <div class="button">
              <a href="#" class="btn btn-custom btn-green" style="padding-right: 40px; padding-left: 40px;"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> خرید </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <br>
  <br>

  <!-- About us -->
  <div class="container-fluid pt-4" style="background: #222;">
    <div class="row">
      <div class="col-md-4 text-center">
        <img src="{{asset('img/aboutus2.png')}}" width="300px" alt="">
      </div>
      <div class="col-md-8" style="padding: 35px;">
        <h2 class="text-right" style="color: #ff3b3b;"> درباره ما </h2>
        <p class="text">سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران
        </p>
        <hr class="v2">
        <h2 class="text-right" style="color: #ff3b3b;"> RedM چیست؟ </h2>
        <p class="text">توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام توضیحات رد ام
          توضیحات رد ام توضیحات رد ام توضیحات رد ام
        </p>
        <br>
        <a href="#" class="dl-btn"> <img src="{{asset('img/redm.ico')}}" width="64px" alt="">  دانلود نرم افزار RedM </a>
      </div>
    </div>
  </div>
  <img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg)" alt="">


</div>

@endsection
