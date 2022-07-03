@extends('layouts.admin')

@section('content')

<div class="row mt-4">
  <div class="col-4 offset-4">
    <div class="card card-custom">
      <h5 class="card-header"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش کاربر </h5>
      <div class="card-body">
        <form method="POST" action="{{ route('save.edit.user', ['id' => $data->id]) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label"> <i class="far fa-id-card" aria-hidden="true"></i> نام محصول </label>
          <input type="text" name="name" value="{{$data->name}}" class="form-control" id="name">
        </div>

        <div class="mb-3">
          <label for="family" class="form-label"> <i class="far fa-id-card" aria-hidden="true"></i> نام خانوادگی </label>
          <input type="text" name="family" value="{{$data->family}}" class="form-control" id="family">
        </div>

        <div class="mb-3">
          <label for="email" class="form-label"> <i class="fas fa-at" aria-hidden="true"></i> ایمیل </label>
          <input type="email" name="email" value="{{$data->email}}" class="form-control" id="email">
        </div>

        <div class="mb-3">
          <label for="steam_id" class="form-label"> <i class="fab fa-steam" aria-hidden="true"></i> استیم آی دی </label>
          <input type="text" name="steam_id" value="{{$data->steam_id}}" class="form-control" id="steam_id">
        </div>

        <div class="mb-3">
          <label for="gold" class="form-label"> <i class="fas fa-coins" aria-hidden="true"></i> طلا </label>
          <input type="number" name="gold" min="0" value="{{$data->gold}}" class="form-control" id="gold">
        </div>


        <hr class="v2">
        <div class="row justify-content-center" style="padding: 0px 10px;">
          <button type="submit" class="btn btn-warning"> ویرایش </button>
        </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
