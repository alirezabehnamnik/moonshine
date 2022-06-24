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

<div class="mask">
  <div class="loader">
    <div class="circle"></div>
    <br>
    <span> درحال بارگذاری... </span>
  </div>
</div>
<img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index: -1;right: 0;" alt="">
<div class="login-form">

  <form method="POST" action="{{ route('admin.login') }}">
      @csrf

      <div class="row mb-3">
          <div class="input-wrapper">
            <input class="@error('email') is-invalid @enderror" type="email" placeholder=" " name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            <label for="search"> <i class="fas fa-at" aria-hidden="true"></i> ایمیل </label>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>
      </div>

      <div class="row mb-3">
          <div class="input-wrapper">
            <input class="@error('password') is-invalid @enderror" type="password" placeholder=" " name="password" required autocomplete="current-password">
            <label for="search"> <i class="fas fa-key" aria-hidden="true"></i> رمزعبور </label>

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>
      </div>

      <div class="row mb-3">
          <div class="col-md-5">
              <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                  <label class="form-check-label" for="remember">
                      {{ __('مرا بخاطر بسپار') }}
                  </label>
              </div>
          </div>
          @if (Route::has('password.request'))
          <!-- <label class="form-check-label">
            <a href="{{ route('password.request') }}">
              <i class="fas fa-key" aria-hidden="true"></i> {{ __('فراموشی رمزعبور') }}
            </a>
          </label> -->
          @endif
      </div>
      <hr class="v2">
      <div class="row mb-0">
          <div class="col-md-12">
              <button type="submit" class="btn btn-custom btn-green" style="width:100%;">
                <i class="fas fa-chevron-right" aria-hidden="true"></i> &nbsp; {{ __('ورود') }}
              </button>

          </div>
      </div>
  </form>

</div>

</body>
</html>
