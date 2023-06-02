<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/admin.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    @notifyCss
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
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
      <div class="wrapper">
          <div class="sidebar">
            <div class="logo-details">
              <i class='bx bxl-c-plus-plus'></i>
              <span class="logo_name">MoonShine</span>
            </div>
            <ul class="nav-links">

              <li class="{{Route::is('admin') ? 'active' : ''}}">
                <a href="{{route('admin')}}">
                  <i class="fas fa-border-all" aria-hidden="true"></i>
                  <span class="link_name"> داشبورد </span>
                </a>
              </li>

              <li class="{{Route::is('home') ? 'active' : ''}}">
                <a href="{{route('home')}}">
                  <i class="fas fa-desktop" aria-hidden="true"></i>
                  <span class="link_name"> صفحه اصلی </span>
                </a>
              </li>

              <li class="{{Route::is('shop') ? 'active' : ''}}">
                <a href="{{route('shop')}}">
                  <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                  <span class="link_name"> فروشگاه </span>
                </a>
              </li>

              <li class="{{Route::is('orders') ? 'active' : ''}}">
                <a href="{{route('orders')}}">
                  <i class="fas fa-receipt" aria-hidden="true"></i>
                  <span class="link_name"> سفارشات </span>
                </a>
              </li>

              <li class="{{Route::is('products*') ? 'active' : ''}}">
                <div class="icon-link">
                  <a href="{{route('products')}}">
                    <i class="fas fa-list" aria-hidden="true"></i>
                    <span class="link_name"> محصولات </span>
                  </a>
                  <i class="fas fa-chevron-down arrow" aria-hidden="true"></i>
                </div>
                <ul class="sub-menu">
                  <li><a href="{{route('categories')}}"> دسته بندی ها </a></li>
                  <li><a href="{{route('options')}}"> خصوصیات </a></li>
                </ul>
              </li>

              <li class="{{Route::is('users') ? 'active' : ''}}">
                <a href="{{route('users')}}">
                  <i class="fas fa-users" aria-hidden="true"></i>
                  <span class="link_name"> کاربران </span>
                </a>
              </li>

              <li>
                <a href="{{route('admin_logout')}}">
                  <i class="fas fa-sign-out text-danger" aria-hidden="true"></i>
                  <span class="link_name text-danger"> خروج </span>
                </a>
              </li>

            </ul>

          </div>
          <section class="home-section">
            <!-- <div class="home-content">
              <i class="fas fa-bars" id="toggle-menu" aria-hidden="true"></i>
             <br />
            </div> -->

            <div class="container-fluid">

              @yield('content')

            </div>

          </section>
        </div>

    </div>
<script type="text/javascript">
function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).html()).select();
  document.execCommand("copy");
  $temp.remove();
}
</script>
</body>
</html>
