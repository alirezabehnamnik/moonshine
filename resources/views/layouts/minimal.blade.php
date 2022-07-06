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
    @notifyCss
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

    @include('notify::components.notify')
    @notifyJs

    <div class="mask">
      <div class="loader">
        <div class="circle"></div>
        <br>
        <span> درحال بارگذاری... </span>
      </div>
    </div>

    <img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index: -1;" alt="">
    <div class="container">
      <div class="row justify-content-center mt-4">
        @yield('content')
      </div>
    </div>
</body>
</html>
