@extends('layouts.minimal')
@section('content')
<div class="col-md-4 col-sm-12">
  <div class="login-navbar shadow-sm">
    <a href="{{route('home')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="خانه"> <i class="fas fa-home" aria-hidden="true"></i> </a>
    <a href="{{route('shop')}}" style="color: #9f9f9f;margin-left: 10px;" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </a>

    <a href="{{ url()->previous() }}" style="color: #9f9f9f;margin-left: 10px;float:left;" data-bs-toggle="tooltip" data-bs-placement="right" title="بازگشت"> <i class="fas fa-chevron-left" aria-hidden="true"></i> </a>
  </div>
  <div class="login-form shadow-sm mt-2">
    <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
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

</div>
@endsection
