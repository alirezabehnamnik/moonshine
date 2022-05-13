@extends('layouts.app')

@section('content')

<!-- Slider -->
<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" style="top:-90px;">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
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
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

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
        <hr>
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
        <hr>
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
        <hr>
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
        <hr>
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
<div class="container-fluid spacer text-center mt-3">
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

<!-- About us -->
<div class="container-fluid" style="background: #192023;">
  <div class="row">
    <div class="col-md-4">
      <img src="{{asset('img/aboutus.png')}}" width="100%" alt="">
    </div>
    <div class="col-md-8" style="padding: 35px;">
      <h2 class="text-right"> درباره ما </h2>
      <p style="line-height: 2">
        سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران سرور مونشاین رول پلی اولین سرور بازی Red Dead Redepmtion 2 آنلاین در ایران
      </p>
    </div>
  </div>
</div>

@endsection
