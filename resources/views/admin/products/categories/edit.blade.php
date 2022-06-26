@extends('layouts.admin')

@section('content')

<div class="row mt-4">
  <div class="col-4 offset-4">
    <div class="card card-custom">
      <h5 class="card-header"> <i class="fas fa-plus" aria-hidden="true"></i> ویرایش دسته بندی </h5>
      <div class="card-body">
        <form method="POST" action="{{ route('save.edit.category', ['id' => $data->id]) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label"> <i class="fas fa-pencil" aria-hidden="true"></i> نام </label>
          <input type="text" value="{{$data->name}}" name="name" class="form-control" id="name" required>
        </div>

        <div class="mb-3">
          <label for="order" class="form-label"> <i class="fas fa-arrow-down-1-9"></i> ترتیب </label>
          <input type="number" value="{{$data->order}}" name="order" class="form-control" id="order" required>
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
