@extends('layouts.app')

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
            <a href="#" class="btn btn-custom btn-pred"> <span class="btn-icon"> <i class="fas fa-eye" aria-hidden="true"></i> </span> مشاهده </a>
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
            <a href="#" class="btn btn-custom btn-pred"> <span class="btn-icon"> <i class="fas fa-eye" aria-hidden="true"></i> </span> مشاهده </a>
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
            <a href="#" class="btn btn-custom btn-pred"> <span class="btn-icon"> <i class="fas fa-eye" aria-hidden="true"></i> </span> مشاهده </a>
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
            <a href="#" class="btn btn-custom btn-pred"> <span class="btn-icon"> <i class="fas fa-eye" aria-hidden="true"></i> </span> مشاهده </a>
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

  <div class="container-fluid">
    <div class="section-title">
      <h2> <span> پرفروش ترین محصولات </span> </h2>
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

  <!-- About us -->
  <div class="container-fluid pt-4" style="background: #222;">
    <div class="row">
      <div class="col-md-4 text-center">
        <img src="{{asset('img/aboutus.png')}}" width="400px" alt="">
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

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="title" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content modal-custom">
      <form id="addToCardForm">

        <div class="modal-header">
          <h5 class="modal-title" id="title">  </h5>
        </div>

        <div class="modal-body">
          <img src="" id="image" width="100%" alt="">
          <br />
          <br />
          <p id="price"> </p>
          <p id="details"></p>
          <input type="hidden" id="product_id" name="product_id">
          <input type="hidden" id="token" name="_token" value="{{ csrf_token() }}">

          <div class="row g-3">
            <div class="col-12">
              <label for="quantity" class="form-label"> <i class="fas fa-pencil" aria-hidden="true"></i> تعداد </label>
              <input type="number" onchange="updatePrice()" min="1" max="10" value="1" name="quantity" class="form-control" id="quantity" required>
              <span class="text-danger" id="quantity-error"></span>
            </div>

            <div class="col-12" id="options">

            </div>

            <div class="col-12">
              <label for="detailsInput" class="form-label"> <i class="fas fa-file-signature"></i> توضیحات (اختیاری) </label>
              <textarea name="name" class="form-control" rows="4" id="detailsInput"></textarea>
              <span class="text-danger" id="details-error"></span>
            </div>
          </div>
          <br />
          <p id="finalPrice" data-price="" class="text-warning text-end"> </p>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-times" aria-hidden="true"></i> لغو </button>
          <button type="submit" class="btn btn-success"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> افزودن به سبد خرید </button>
        </div>
    </form>
    </div>
  </div>
</div>

<script type="text/javascript">
  function updatePrice() {
    var finalPrice = $('#finalPrice').attr('data-price');
    var quantity = $('#quantity').val();
    finalPrice = +finalPrice * +quantity;
    // Select
    var e = document.getElementById("selectList");
    if (e) {
      var val = e.options[e.selectedIndex].value;
      if (val != 0) {
        finalPrice = +e.getAttribute('data-price') + +finalPrice;
      }
    }
    // Radio
    var radio = $('input[type=radio]:checked');
    if (radio.length > 0 && radio.val() != 0) {
      finalPrice = +radio.attr('data-price') + +finalPrice;
    }
    // Checkbox
    var checkbox = $('input[type=checkbox]:checked');
    if (checkbox.is(':checked')) {
      finalPrice = +checkbox.attr('data-price') + +finalPrice;
    }
    $('#finalPrice').html('<i class="fas fa-dollar" aria-hidden="true"></i> قیمت نهایی: ' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(finalPrice) + ' تومان');
  }

  function sortProducts(e) {
    let searchForm = $('#searchForm');
    searchForm.submit();
  }
</script>

@endsection
