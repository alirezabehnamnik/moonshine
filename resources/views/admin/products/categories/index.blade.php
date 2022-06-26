@extends('layouts.admin')

@section('content')

<div class="row">
  <div class="top-bar">
    <i class="fas fa-list-ul" aria-hidden="true"></i> دسته بندی ها
  </div>
  <hr>
  <div class="col-12">
    <div class="row">
      <div class="col-12">
        <a href="{{route('add.category')}}" class="btn btn-primary"> <i class="fas fa-plus" aria-hidden="true"></i> افزودن دسته بندی </a>
      </div>
    </div>
    <br>
    <div class="row">
      <div class="col-12">
        <table class="table text-center table-bordered table-dark table-dark-custom table-responsive table-stripped table-hover">
          <thead>
            <th> نام </th>
            <th> ترتیب </th>
            <th> عملیات </th>
          </thead>
          <tbody>
            @foreach ($data as $v)
              <tr>
                <td> {{$v->name}} </td>
                <td> {{$v->order}} </td>
                <td>
                     <a class="btn btn-primary" href="{{route('edit.category', ['id' => $v->id])}}"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش </a>
                     <a class="btn btn-danger" href="{{route('delete.category', ['id' => $v->id])}}"> <i class="fas fa-trash" aria-hidden="true"></i> حذف </a>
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
