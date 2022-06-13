<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> فروشگاه {{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/shop.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/shop.css') }}" rel="stylesheet">
</head>
<body>

    <div class="mask">
      <div class="loader">
        <div class="circle"></div>
        <br>
        <span> درحال بارگذاری... </span>
      </div>
    </div>

    <div id="app">
      <nav class="navbar navbar-expand-md navbar-dark shadow-sm navbar-custom">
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
                        <a class="nav-link {{Route::is('shop') ? 'active' : ''}}" href="{{route('shop')}}"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> فروشگاه </a>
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
                        <a href="#">
                          <span class="fa-stack fa-md" data-toggle="tooltip" title="ثبت نام">
                            <i class="fas fa-circle fa-stack-2x" style="color: #222222;"></i>
                            <i class="fas fa-user-plus fa-stack-1x" style="color: #9f9f9f"></i>
                          </span>
                        </a>
                        <br>
                        <br>
                        <a href="#">
                          <span class="fa-stack fa-md" data-toggle="tooltip" title="ورود">
                            <i class="fas fa-circle fa-stack-2x" style="color: #222222;"></i>
                            <i class="fas fa-sign-in fa-stack-1x" style="color: #9f9f9f"></i>
                          </span>
                        </a>
                      @else
                        <li class="nav-item" id="cartDD">
                          <a id="cartDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                              <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                          </a>

                          <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="cartDropdown">
                              <div class="dropdown-item">
                                <!-- <span> سبد خرید شما خالی است! </span> -->
                                <table class="table table-bordered table-dark table-borderless">
                                  <thead>
                                    <th> # </th>
                                    <th> نام کالا </th>
                                    <th> تعداد </th>
                                    <th> قیمت </th>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td> 1 </td>
                                      <td> خانه خانه خانه خانه </td>
                                      <td> 1 </td>
                                      <td> 50,000 </td>
                                    </tr>
                                    <tr>
                                      <td> 2 </td>
                                      <td> خانه </td>
                                      <td> 1 </td>
                                      <td> 60,000 </td>
                                    </tr>
                                  </tbody>
                                </table>
                                <hr class="v2">
                                مجموع: 110,000
                                <div class="btn btn-custom btn-pred">
                                  <span class="btn-icon"> <i class="fas fa-sack-dollar"></i> </span>
                                  پرداخت
                                </div>
                              </div>

                              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                  @csrf
                              </form>
                          </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a id="userDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <i class="far fa-user" aria-hidden="true"></i>
                            </a>

                            <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}">
                                    <i class="far fa-eye" aria-hidden="true"></i> نمایش پروفایل
                                </a>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out" aria-hidden="true"></i> {{ __('خروج') }}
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
      <img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;" alt="">
        @yield('content')

        <br>

        @include('layouts/footer')

    </div>
</body>
</html>
