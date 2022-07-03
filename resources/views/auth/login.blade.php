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

<div class="mask">
  <div class="loader">
    <div class="circle"></div>
    <br>
    <span> درحال بارگذاری... </span>
  </div>
</div>

@include('notify::components.notify')
@notifyJs

<img src="{{asset('img/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index: -1;right: 0;" alt="">
<div class="login-form">

  <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true"> <i class="fas fa-sign-in" aria-hidden="true"></i> ورود </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"> <i class="fas fa-user-plus" aria-hidden="true"></i> ثبت نام </button>
    </li>
  </ul>
  <hr class="v2">
  <div class="tab-content" id="pills-tabContent">
    <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
      <form method="POST" action="{{ route('login') }}">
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
    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
      <form method="POST" action="{{ route('register') }}">
          @csrf

          <div class="row mb-3">
              <div class="input-wrapper">
                <input id="name" class="@error('name') is-invalid @enderror" type="text" placeholder=" " name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                <label for="name"> <i class="fas fa-user" aria-hidden="true"></i> نام </label>

                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input id="family" class="@error('family') is-invalid @enderror" type="text" placeholder=" " name="family" value="{{ old('family') }}" required autocomplete="family">
                <label for="family"> <i class="fas fa-user" aria-hidden="true"></i> نام خانوادگی </label>

                @error('family')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input id="email" class="@error('email') is-invalid @enderror" type="email" placeholder=" " name="email" value="{{ old('email') }}" required autocomplete="email">
                <label for="email"> <i class="fas fa-email" aria-hidden="true"></i> ایمیل </label>

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input id="steam_id" class="@error('steam_id') is-invalid @enderror" type="text" placeholder=" " name="steam_id" value="{{ old('steam_id') }}" required autocomplete="steam_id">
                <label for="steam_id"> <i class="fab fa-steam" aria-hidden="true"></i> آی دی استیم </label>
                <br>
                <br>
                <small> راهنما </small>
                @error('steam_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input id="password" class="@error('password') is-invalid @enderror" type="password" placeholder=" " name="password" required autocomplete="new-password">
                <label for="password"> <i class="fas fa-lock" aria-hidden="true"></i> رمزعبور </label>

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input id="password-confirm" type="password" class="@error('password_confirmation') is-invalid @enderror" placeholder=" " name="password_confirmation" required autocomplete="new-password">
                <label for="password-confirm"> <i class="fas fa-lock" aria-hidden="true"></i> تکرار رمزعبور </label>

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <hr class="v2">
          <div class="row mb-0">
              <div class="col-md-12">
                  <button type="submit" class="btn btn-custom btn-green" style="width:100%;">
                    <i class="fas fa-plus" aria-hidden="true"></i> &nbsp; {{ __('ثبت نام') }}
                  </button>
              </div>
          </div>
      </form>
    </div>
  </div>

</div>

</body>
</html>
