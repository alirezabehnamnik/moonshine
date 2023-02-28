@extends('layouts.admin')

@section('content')

<div class="row">
  <div class="top-bar">
    <i class="fas fa-list-check" aria-hidden="true"></i> خصوصیات
  </div>
  <hr>
  <div class="col-12">
    <div class="row">
      <div class="col-12">
        <a href="{{route('add.option')}}" class="btn btn-primary"> <i class="fas fa-plus" aria-hidden="true"></i> افزودن دسته بندی </a>
      </div>
    </div>
    <br>
    <div class="row">
      <div class="col-12">
        <table class="table text-center table-bordered table-dark table-dark-custom table-responsive table-stripped table-hover">
          <thead>
            <th> نام </th>
            <th> نوع </th>
            <th> فیلد اجباری است؟ </th>
            <th> مقدار </th>
            <th> قیمت (تومان) </th>
            <th> عملیات </th>
          </thead>
          <tbody>
            @foreach ($data as $v)
              <tr>
                <td> {{$v->name}} </td>
                <td>
                     @if ($v->type == 'checkbox')
                      گزینه
                     @elseif ($v->type == 'radio')
                      گزینه رادیوی
                     @elseif ($v->type == 'select')
                      لیست
                     @endif
                </td>
                <td>
                      @if ($v->required == 1)
                       <span class="text-success"> <i class="fas fa-check" aria-hidden="true"></i> </span>
                      @elseif ($v->required == 0)
                       <span class="text-danger"> <i class="fas fa-times" aria-hidden="true"></i> </span>
                      @endif
                </td>
                <td> {{implode(',', $v->value)}} </td>
                <td> {{implode(',', $v->price)}} </td>
                <td>
                     <a class="btn btn-primary" href="{{route('edit.option', ['id' => $v->id])}}"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش </a>
                     <a class="btn btn-danger" href="{{route('delete.option', ['id' => $v->id])}}"> <i class="fas fa-trash" aria-hidden="true"></i> حذف </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>


  </div>
</div>

@endsection
