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
    <a href="{{route('home')}}" class="back-to-top" style="left: -20px;">
      <span class="fa-stack fa-lg">
        <i class="fas fa-circle fa-stack-2x" style="color: #1a1a1d;"></i>
        <i class="fas fa-home fa-stack-1x" style="color: #9f9f9f"></i>
      </span>
    </a>
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش اطلاعا ت کاربری </button>
    </li>

  </ul>
  <hr class="v2">
  <div class="tab-content" id="pills-tabContent">
    <div class="tab-pane fade show active" id="updateProfile" role="tabpanel" aria-labelledby="login-tab">
      <form method="POST" action="{{ route('update.profile') }}">
          @csrf

          <div class="row mb-3">
              <div class="input-wrapper">
                <input class="@error('name') is-invalid @enderror" type="text" placeholder=" " name="name" value="{{Auth::user()->name}}" required autocomplete="name" autofocus>
                <label for="name"> <i class="far fa-id-card" aria-hidden="true"></i> نام </label>

                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input class="@error('family') is-invalid @enderror" type="text" placeholder=" " name="family" value="{{Auth::user()->family}}" required autocomplete="family" autofocus>
                <label for="family"> <i class="far fa-id-card" aria-hidden="true"></i> نام خانوادگی </label>

                @error('family')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>

          <div class="row mb-3">
              <div class="input-wrapper">
                <input class="@error('email') is-invalid @enderror" type="email" placeholder=" " name="email" value="{{Auth::user()->email}}" required autocomplete="email" autofocus>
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
                <input class="@error('steam_id') is-invalid @enderror" type="text" placeholder=" " name="steam_id" value="{{Auth::user()->steam_id}}" required autocomplete="steam_id" autofocus>
                <label for="steam_id"> <i class="fab fa-steam" aria-hidden="true"></i> استیم آی دی </label>

                @error('family')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
          </div>
          <hr class="v2">
          <div class="row mb-3">
              <div class="input-wrapper">
                <input class="@error('new_password') is-invalid @enderror" type="password" placeholder=" " name="new_password" autocomplete="current-new_password">
                <label for="new_password"> <i class="fas fa-key" aria-hidden="true"></i> رمزعبور جدید </label>
                <br />
                <br />
                <small class="text-danger" style="line-height: 1.4;"> درصورتی که قصد تغییر رمزعبور خود را ندارید این قسمت را خالی بگذارید! </small>
                @error('new_password')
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
                    <i class="fas fa-edit" aria-hidden="true"></i> &nbsp; {{ __('ویرایش') }}
                  </button>

              </div>
          </div>
      </form>
    </div>
  </div>

</div>

</body>
</html>
