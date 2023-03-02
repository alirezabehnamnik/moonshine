<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" type="image/x-icon" href="{{asset('img/favicon.png')}}">

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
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

      <img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;" alt="">
      <nav class="navbar navbar-expand-md sticky-top navbar-dark shadow-sm navbar-custom">
          <div class="container-fluid">
              <a class="navbar-brand" href="{{ url('/') }}">
                  <img src="{{asset('img/header.png')}}" width="196px" alt="">
                  {{-- {{ config('app.name', 'Laravel') }} --}}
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
                        <a class="nav-link" href="https://discord.gg/TwrkV7G" target="_blank"> <i class="fab fa-discord" aria-hidden="true"></i> دیسکورد </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="discord://discord.com/channels/748174182369460367/928412505540280351/928633103809912863"> <i class="fas fa-book" aria-hidden="true"></i> قوانین </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="discord://discord.com/users/554286075972026369"> <i class="fas fa-headset"
                          aria-hidden="true"></i> پشتیبانی </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#contactus"> <i class="fas fa-phone"
                          aria-hidden="true"></i> تماس با ما </a>
                    </li>
                  </ul>

                  <!-- Right Side Of Navbar -->
                  <ul class="navbar-nav ms-auto">
                      <!-- Authentication Links -->
                      @guest
                        <a href="{{route('login')}}" style="color: #c6c6c6;">
                          ورود / ثبت نام
                        </a>
                      @else
                        <li class="nav-item dropdown">
                            <a id="userDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <i class="far fa-user" aria-hidden="true"></i>
                            </a>

                            <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="far fa-eye" aria-hidden="true"></i> نمایش پروفایل
                                </a>
                                <a class="dropdown-item" href="{{ route('show.orders') }}">
                                    <i class="fas fa-list-ul" aria-hidden="true"></i> سفارشات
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


        @include('sidebar')

        @yield('content')

        <br>

        @include('layouts/footer')

    </div>
</body>
</html>
