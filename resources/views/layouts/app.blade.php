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
        <nav class="navbar navbar-expand-md fixed-top navbar-dark shadow-sm navbar-custom">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{asset('img/logo.png')}}" width="64px" alt="">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                      <li class="nav-item">
                        <a class="nav-link {{Route::is('home') ? 'active' : ''}}" href="{{route('home')}}"> <i class="fas fa-home" aria-hidden="true"></i> صفحه اصلی </a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link" href="{{route('home')}}"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> فروشگاه </a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link" href="{{route('home')}}"> <i class="fas fa-download" aria-hidden="true"></i> دانلود ها </a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link" href="{{route('home')}}"> <i class="fas fa-newspaper" aria-hidden="true"></i> آموزش  </a>
                      </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('ورود') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('ثبت نام') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('خروج') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                    <!-- <div class="cart-icon">
                      <i class="fas fa-basket-shopping"></i>
                    </div> -->
                </div>
            </div>
        </nav>

        <div class="sidebar">
          asd
        </div>

        @yield('content')

        <br>

        <div class="footer">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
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
              <div class="col-md-2">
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
              <div class="col-md-2">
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
              <div class="col-md-2">
                <div class="footer-title">
                  <span> نماد ها </span>
                </div>
                <div class="text-center">
                  <img src="https://ps.w.org/logo-manager-for-enamad/assets/icon-256x256.png?rev=1250017" alt="">
                </div>
              </div>
              <div class="offset-md-2 col-md-4">
                <img src="{{asset('img/logo.png')}}" width="192px" alt="">
              </div>
            </div>
            <br>
            <div class="row">
              <div class="col-md-12">
                <div class="cp"> طراحی با <i class="fas fa-heart fa-beat" style="color: #ff3b3b;" aria-hidden="true"></i> توسط تیم <span style="color: #ff3b3b;">MoonShine</span>. تمامی حقوق محفوظ است. </div>
              </div>
            </div>
          </div>
        </div>

    </div>
</body>
</html>
