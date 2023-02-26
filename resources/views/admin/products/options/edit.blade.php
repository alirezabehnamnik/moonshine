@extends('layouts.admin')

@section('content')

<div class="row mt-4">
  <div class="col-4 offset-4">
    <div class="card card-custom">
      <h5 class="card-header"> <i class="fas fa-plus" aria-hidden="true"></i> ویرایش خصوصیت </h5>
      <div class="card-body">
        <form method="POST" action="{{ route('save.edit.option', ['id' => $data->id]) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label"> <i class="fas fa-pencil" aria-hidden="true"></i> نام </label>
          <input type="text" value="{{$data->name}}" name="name" class="form-control" id="name" required>
        </div>

        <div class="mb-3">
          <label for="type" class="form-label"> <i class="fas fa-check-to-slot" aria-hidden="true"></i> نوع </label>
          <select class="form-control" name="type" required>
            <option value="checkbox" {{$data->type == 'checkbox' ? 'selected' : ''}}> گزینه </option>
            <option value="radio" {{$data->type == 'radio' ? 'selected' : ''}}> گزینه رادیوی </option>
            <option value="select" {{$data->type == 'select' ? 'selected' : ''}}> لیست </option>
          </select>
        </div>

        <div class="mb-3 form-check form-switch">
          <input type="checkbox" name="required" value="1" class="form-check-input" id="required" {{$data->required ? 'checked' : ''}}>
          <label class="form-check-label" for="required"> فیلد اجباری است؟ </label>
        </div>

        <div class="mb-3">
          <label for="value" class="form-label"> <i class="fas fa-biohazard" aria-hidden="true"></i> مقدار </label>
          <input type="text" value="{{implode(',', $data->value)}}" name="value" class="form-control" id="value" required>
        </div>

        <div class="mb-3">
          <label for="price" class="form-label"> <i class="fas fa-dollar"></i> قیمت (تومان) </label>
          <input type="text" value="{{implode(',', $data->price)}}" name="price" class="form-control" id="price" required>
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
