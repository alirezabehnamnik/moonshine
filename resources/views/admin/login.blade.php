@extends('layouts.minimal')
@section('content')
<div class="col-md-4 col-sm-12">
  <div class="login-navbar shadow-sm">
    <a href="{{route('home')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="خانه"> <i class="fas fa-home" aria-hidden="true"></i> </a>
    <a href="{{route('shop')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </a>
  </div>
  <div class="login-form shadow-sm mt-2">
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

</div>
@endsection
