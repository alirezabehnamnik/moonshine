@extends('layouts.admin')

@section('content')

<div class="row">
  <div class="top-bar">
    <i class="fas fa-border-all" aria-hidden="true"></i> داشبورد
  </div>
  <hr>
  <div class="col-12">
    <div class="row">

      <div class="col-3">
        <div class="status-box">
          <div class="max">
            سفارشات جدید
            <span> {{$todayOrders}} </span>
          </div>
          <div class="new">
            <i class="fas fa-shopping-cart" aria-hidden="true"></i>

            <span> {{$maxOrders}} </span>
          </div>
          <div class="link">
            <a href="{{route('orders')}}">
              نمایش سفارشات
            </a>
          </div>
        </div>
      </div>

      <div class="col-3">
        <div class="status-box">
          <div class="max">
             تیکت ها جدید
            <span> 2 </span>
          </div>
          <div class="new">
            <i class="fas fa-envelope" aria-hidden="true"></i>

            <span> 10 </span>
          </div>
          <div class="link">
            <a href="#">
              نمایش  تیکت ها
            </a>
          </div>
        </div>
      </div>

      <div class="col-3">
        <div class="status-box">
          <div class="max">
            کاربران جدید
            <span> {{$todayUsers}} </span>
          </div>
          <div class="new">
            <i class="fas fa-users icon" aria-hidden="true"></i>

            <span> {{$maxUsers}} </span>
          </div>
          <div class="link">
            <a href="{{route('users')}}">
              نمایش کاربران
            </a>
          </div>
        </div>
      </div>


    </div>
  </div>
</div>

@endsection
