@extends('layouts.admin')

@section('content')

<div class="row">
  <div class="top-bar">
    <i class="fas fa-list" aria-hidden="true"></i> محصولات
  </div>
  <hr>
  <div class="col-12">
    <div class="row">
      <div class="col-12">
        <a href="{{route('add.product')}}" class="btn btn-primary"> <i class="fas fa-plus" aria-hidden="true"></i> افزودن محصول </a>
      </div>
    </div>
    <br>
    <div class="row">
      <div class="col-12">
        <table class="table text-center table-bordered table-dark table-dark-custom table-responsive table-stripped table-hover">
          <thead>
            <th> آی دی </th>
            <th> نام </th>
            <th> تصویر </th>
            <th> توضیحات </th>
            <th> دسته بندی </th>
            <th> قیمت </th>
            <th> تخفیف </th>
            <th> خصوصیات </th>
            <th> پرفروش </th>
            <th> تگ ها </th>
            <th> وضعیت </th>
            <th> عملیات </th>
          </thead>
          <tbody>
            @foreach ($data as $v)
              <tr>
                <td> {{$v->id}} </td>
                <td> {{$v->name}} </td>
                <td> <a href="{{asset("img/products/$v->image")}}" target="blank"> <img src="{{asset("img/products/$v->image")}}" width="64px" alt=""> </a> </td>
                <td> {{$v->details}} </td>
                <td> {{$v->Category->name}} </td>
                <td> {{$v->price}} </td>
                <td> {{$v->off == 0 ? '-' : $v->off.'%'}} </td>
                <td>
                     @if ($v->options)
                       @foreach ($v->options as $d)
                        @if ($v->Option($d)['has_data'] == 1)

                          {{$v->Option($d)['name']}}:
                          @foreach ($v->Option($d)['data'] as $op)
                            {{$op['value']}} ({{$op['price']}})
                          @endforeach
                          @if (!$loop->last)</br>@endif
                        @else
                          -
                        @endif

                       @endforeach
                     @else
                      -
                     @endif
                </td>
                <td>
                  @if ($v->is_top == 1)
                   <span class="text-success"> <i class="fas fa-check" aria-hidden="true"></i> </span>
                  @elseif ($v->is_top == 0)
                   <span class="text-danger"> <i class="fas fa-times" aria-hidden="true"></i> </span>
                  @endif
                </td>
                <td>
                     @if ($v->tags)
                       @php
                         $str = implode(',', $v->tags);
                       @endphp
                      {{$str}}
                     @else
                      -
                     @endif
                </td>
                <td>
                     @if ($v->enabled == 1)
                      <span class="text-success"> <i class="fas fa-check" aria-hidden="true"></i> </span>
                     @elseif ($v->enabled == 0)
                      <span class="text-danger"> <i class="fas fa-times" aria-hidden="true"></i> </span>
                     @endif
                </td>
                <td>
                     <a class="btn btn-primary" href="{{route('edit.product', ['id' => $v->id])}}"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش </a>
                     <a class="btn btn-danger" href="{{route('delete.product', ['id' => $v->id])}}"> <i class="fas fa-trash" aria-hidden="true"></i> حذف </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{$data->links()}}

  </div>
</div>

@endsection
