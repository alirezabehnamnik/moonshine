<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app">

        @include('layouts.navbar')

        @include('sidebar')

        @yield('content')

        <br>

        <div class="footer">
          <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                  <span> <i class="fas fa-bell" style="color: #ff3b3b" aria-hidden="true"></i> ما را در شبکه های اجتماعی دنبال کنید: </span>
                  <a href="#"> <i class="fab fa-instagram ig" aria-hidden="true"></i> </a>
                  <a href="#"> <i class="fab fa-discord discord" aria-hidden="true"></i> </a>
                </div>
                <a href="#top" class="back-to-top">
                  <span class="fa-stack fa-lg">
                    <i class="fas fa-circle fa-stack-2x" style="color: #1a1a1d;"></i>
                    <i class="fas fa-arrow-up fa-stack-1x" style="color: #9f9f9f"></i>
                  </span>
                </a>
            </div>
            <hr class="v2">
            <div class="row">
              <div class="col-lg-2">
                <div class="footer-title">
                  <span> دسترسی سریع </span>
                </div>
                <ul class="footer-list">
                  <li> <a href="#"> <i class="fas fa-book"></i> قوانین </a> </li>
                  <li> <a href="#"> <i class="far fa-rectangle-list"></i> ثبت شکایت </a> </li>
                  <li> <a href="#"> <i class="fas fa-graduation-cap"></i> آموزش </a> </li>
                  <li> <a href="#"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> فروشگاه </a> </li>
                </ul>
              </div>
              <div class="col-lg-2">
                <div class="footer-title">
                  <span> لینک های مفید </span>
                </div>
                <ul class="footer-list">
                  <li> <a href="#"> <i class="fab fa-steam" aria-hidden="true"></i> استیم </a> </li>
                  <li> <a href="#"> <i class="fas fa-star" aria-hidden="true"></i> راک استار </a> </li>
                  <li> <a href="#"> <i class="fab fa-discord" aria-hidden="true"></i> دیسکورد </a> </li>
                  <li> <a href="#"> <i class="fab fa-steam" aria-hidden="true"></i> استیم دی بی </a> </li>
                </ul>
              </div>
              <div class="offset-lg-5 col-lg-3 mt-4 text-left">
                <div class="row">
                  <div class="col-lg-4">
                    <img src="{{asset('img/namad/idpay.png')}}" alt="" data-bs-toggle="tooltip" data-bs-placement="top" width="100%">
                  </div>
                  <div class="col-lg-4">
                      <img src="{{asset('img/namad/zarinpal.png')}}" alt="" data-bs-toggle="tooltip" data-bs-placement="top" width="100%">
                  </div>
                  <div class="col-lg-4">
                    <img src="{{asset('img/namad/enamad.png')}}" alt="" data-bs-toggle="tooltip" data-bs-placement="top" width="100%">
                  </div>
                </div>
              </div>
            </div>
            <br>
            <div class="row">
              <div class="col-lg-12">
                <div class="cp"> طراحی با <i class="fas fa-heart fa-beat" style="color: #ff3b3b;" aria-hidden="true"></i> توسط تیم <span style="color: #ff3b3b;">MoonShine</span>. تمامی حقوق محفوظ است. </div>
              </div>
            </div>
          </div>
        </div>

    </div>
</body>
</html>
