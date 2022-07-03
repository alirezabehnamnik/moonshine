@extends('layouts.admin')

@section('content')

<div class="row">
  <div class="top-bar">
    <i class="fas fa-list" aria-hidden="true"></i> کابران
  </div>
  <hr>
  <div class="col-12">
    <div class="row">
      <div class="col-12">
        <table class="table text-center table-bordered table-dark table-dark-custom table-responsive table-stripped table-hover">
          <thead>
            <th> آی دی </th>
            <th> نام </th>
            <th> نام خانوادگی </th>
            <th> ایمیل </th>
            <th> آی دی استیم </th>
            <th> گلد </th>
            <th> وضعیت </th>
            <th> عملیات </th>
          </thead>
          <tbody>
            @foreach ($data as $v)
              <tr>
                <td> {{$v->id}} </td>
                <td> {{$v->name}} </td>
                <td> {{$v->family}} </td>
                <td> {{$v->email}} </td>
                <td> {{$v->steam_id}} </td>
                <td> {{$v->gold}} </td>
                <td>
                     @if ($v->enabled == 1)
                      <span class="text-success"> <i class="fas fa-check" aria-hidden="true"></i> </span>
                     @elseif ($v->enabled == 0)
                      <span class="text-danger"> <i class="fas fa-times" aria-hidden="true"></i> </span>
                     @endif
                </td>
                <td>
                     <a class="btn btn-primary" href="{{route('edit.user', ['id' => $v->id])}}"> <i class="fas fa-edit" aria-hidden="true"></i> ویرایش </a>
                     @if ($v->enabled == 1)
                      <a class="btn btn-danger" href="{{route('banUnban.user', ['id' => $v->id])}}"> <i class="fas fa-ban" aria-hidden="true"></i> بن </a>
                     @elseif ($v->enabled == 0)
                      <a class="btn btn-success" href="{{route('banUnban.user', ['id' => $v->id])}}"> <i class="fas fa-unlock" aria-hidden="true"></i> آنبن </a>
                     @endif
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
