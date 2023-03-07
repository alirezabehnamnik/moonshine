<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> فروشگاه {{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" type="image/x-icon" href="{{asset('img/favicon.png')}}">

    <!-- Scripts -->
    <script src="{{ asset('js/shop.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    @notifyCss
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

    @include('notify::components.notify')
    @notifyJs

    <div id="app">
      @if (Auth::guard('admin')->user())
        <div style="background:black; color: white;position:relative;z-index: 1;">
          You are an admin
        </div>
      @endif
      <nav class="navbar navbar-expand-md navbar-dark shadow-sm navbar-custom">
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
                        <a class="nav-link" href="discord://discord.com/users/554286075972026369"> <i class="fas fa-headset" aria-hidden="true"></i> پشتیبانی </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#contactus"> <i class="fas fa-phone" aria-hidden="true"></i> تماس با ما </a>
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
                        <li class="nav-item" id="cartDD">
                          @php
                            if ($cart) {
                              $count = count($cart);
                            } else {
                              $count = 0;
                            }
                          @endphp
                          <span class="count">
                            {{$count}}
                          </span>
                          <a id="cartDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                              <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                          </a>

                          <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="cartDropdown">
                              <div class="shopping-cart dropdown-item">
                                @if ($cart)
                                  @php
                                   $price = 0;
                                  @endphp
                                  <ul class="shopping-cart-items">
                                    @foreach ($cart as $v)
                                      <li class="clearfix">
                                        <img src="{{asset('/img/products/'.$v->Product->image)}}" width="70" height="70" alt="{{$v->Product->name}}" />
                                        <span class="item-name"> {{$v->Product->name}} </span>
                                        <span class="item-price">
                                          @if ($v->Product->off)
                                            {{number_format($v->Product->price - (($v->Product->price * $v->Product->off) / 100))}} تومان
                                          @else
                                            {{number_format($v->Product->price)}} تومان
                                          @endif
                                        </span>
                                        <span class="item-quantity"> تعداد: {{$v->quantity}} </span>
                                        <br>
                                        <span class="item-quantity">
                                          @if ($v->options)
                                            @foreach (json_decode($v->options) as $k)
                                              {{$v->Option($k->id)->name}}:
                                                @foreach ($k->data as $f)
                                                  {{$f}} (+{{number_format($v->OptionPrice($k->id,$f))}}) @if (!$loop->last), @endif
                                                @endforeach
                                                <br />
                                            @endforeach
                                          @else
                                           -
                                          @endif
                                        </span>
                                        <div class="remove text-danger">
                                          <a href="{{route('remove.cart', ['id' => $v->id])}}"> <i class="fas fa-times" aria-hidden="true"></i> </a>
                                        </div>
                                      </li>
                                      @php
                                        if ($v->Product->off) {
                                          $pp = ($v->Product->price - (($v->Product->price * $v->Product->off) / 100)) * $v->quantity;
                                        } else {
                                          $pp = $v->Product->price * $v->quantity;
                                        }
                                        if ($v->options) {
                                          foreach (json_decode($v->options) as $d) {
                                            foreach ($d->data as $q) {
                                              $pp = $pp + $v->OptionPrice($d->id,$q);
                                            }
                                          }
                                        }
                                        $price = $price + $pp;
                                      @endphp
                                    @endforeach
                                  </ul>
                                  <hr class="v2">
                                  <div class="mb-2"> مجموع: {{number_format($price)}} تومان </div>
                                  <a href="{{route('order')}}" class="btn btn-custom btn-pred">
                                    <span class="btn-icon"> <i class="fas fa-sack-dollar"></i> </span>
                                    پرداخت
                                  </a>
                                @else
                                  <span> سبد خرید شما خالی است! </span>
                                @endif
                              </div>
                          </div>
                        </li>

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
      <img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index: -1;" alt="">
        @yield('content')

        <br>

        @include('layouts/footer')

    </div>
</body>
</html>
