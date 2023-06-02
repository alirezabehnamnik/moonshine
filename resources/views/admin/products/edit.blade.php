@extends('layouts.admin')

@section('content')

<div class="row mt-4">
  <div class="col-4 offset-4">
    <div class="card card-custom">
      <h5 class="card-header"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش محصول </h5>
      <div class="card-body">
        <form method="POST" action="{{ route('save.edit.product', ['id' => $data->id]) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label"> <i class="fas fa-pencil" aria-hidden="true"></i> نام محصول </label>
          <input type="text" name="name" value="{{$data->name}}" class="form-control" id="name" required>
        </div>

        <div class="mb-3">
          <label for="image" class="form-label"> <a href="{{asset("/img/products/$data->image")}}" target="_blank"> <i class="fas fa-image" aria-hidden="true"></i> تصویر </a> </label>
          <input type="file" name="image2" class="form-control" id="image">
        </div>

        <div class="mb-3">
          <label for="details" class="form-label"> <i class="fas fa-file-signature"></i> توضیحات </label>
          <textarea name="details" class="form-control" id="details" required> {{$data->details}} </textarea>
        </div>

        <div class="mb-3">
          <label for="category_id" class="form-label"> <i class="fas fa-list-ul" aria-hidden="true"></i> دسته بندی </label>
          <select class="form-control" name="category_id" required>
            @foreach ($categories as $v)
              <option value="{{$v->id}}" {{$data->category_id == $v->id ? 'selected' : ''}}> {{$v->name}} </option>
            @endforeach
          </select>
        </div>

        <span> <i class="fas fa-list-check" aria-hidden="true"></i> گزینه ها </span>
        <br />
        @foreach ($options as $o)
          <div class="mb-3 form-check form-check-inline">
            <input type="checkbox" name="options[]" value="{{$o->id}}" class="form-check-input" id="options{{$o->id}}" {{in_array($o->id, $data->options) ? 'checked' : ''}}>
            <label class="form-check-label" for="options{{$o->id}}"> <b>{{$o->name}}:</b> {{implode(",",$o->value)}} </label>
          </div>
        @endforeach

        <div class="mb-3">
          <label for="price" class="form-label"> <i class="fas fa-dollar" aria-hidden="true"></i> قیمت (تومان) </label>
          <input type="number" name="price" class="form-control" value="{{$data->price}}" id="price" required>
        </div>

        <div class="mb-3">
          <label for="tags" class="form-label"> <i class="fas fa-hashtag" aria-hidden="true"></i> تگ ها </label>
          @if ($data->tags)
            @php
              $str = implode(',', $data->tags);
            @endphp
          @else
           @php
             $str = null;
           @endphp
          @endif
          <input type="text" value="{{$str}}" name="tags" class="form-control" id="tags" aria-describedby="tagsHelp">
          <div id="tagsHelp" class="form-text">تگ ها را با , از هم جدا کنید</div>
        </div>

        <div class="mb-3 form-check form-switch">
          <input type="checkbox" name="is_top" value="1" class="form-check-input" id="is_top" {{$data->is_top ? 'checked' : ''}}>
          <label class="form-check-label" for="is_top"> محصول پرفروش است؟ </label>
        </div>

        <div class="mb-3">
          <label for="off" class="form-label"> <i class="fas fa-percent" aria-hidden="true"></i> تخفیف </label>
          <input type="number" value="{{$data->off == 0 ? '' : $data->off}}" min="0" max="100" name="off" class="form-control" id="off" aria-describedby="offHelp">
          <div id="offHelp" class="form-text"> بین 1 تا 100 درصد تخفیف را وارد کنید </div>
        </div>

        <div class="mb-3 form-check form-switch">
          <input type="checkbox" name="enabled" value="1" class="form-check-input" id="enabled" {{$data->enabled ? 'checked' : ''}}>
          <label class="form-check-label" for="enabled"> محصول فعال است؟ </label>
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
