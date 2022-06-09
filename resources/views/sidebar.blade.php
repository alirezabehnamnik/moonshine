<div class="sidebar">
  <div class="logo">
    <img src="{{asset('img/logo64.png')}}" width="54px" alt="">
  </div>
  <hr class="v2">
  <ul class="menu-item">
    <a href="#" data-toggle="stooltip" title="خانه"> <li class="mitem"> <i class="fas fa-home" aria-hidden="true"></i> </li> </a>
    <a href="#" data-toggle="stooltip" title="فروشگاه"> <li class="mitem"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </li> </a>
    <a href="#" data-toggle="stooltip" title="آموزش"> <li class="mitem"> <i class="fas fa-newspaper" aria-hidden="true"></i> </li> </a>
  </ul>
  <div class="user-panel">
    <hr class="v2">
    @guest
      <a href="#">
        <span class="fa-stack fa-md" data-toggle="stooltip" title="ثبت نام">
          <i class="fas fa-circle fa-stack-2x" style="color: #222222;"></i>
          <i class="fas fa-user-plus fa-stack-1x" style="color: #9f9f9f"></i>
        </span>
      </a>
      <br>
      <br>
      <a href="#">
        <span class="fa-stack fa-md" data-toggle="stooltip" title="ورود">
          <i class="fas fa-circle fa-stack-2x" style="color: #222222;"></i>
          <i class="fas fa-sign-in fa-stack-1x" style="color: #9f9f9f"></i>
        </span>
      </a>
    @else
      <br>
      <a href="#">
        <span class="user-avatar" data-toggle="stooltip" title="{{Auth::user()->name}} {{Auth::user()->family}}">
          @php
            $fc = strtoupper(substr(Auth::user()->email, 0, 1));
          @endphp
          {{$fc}}
        </span>
      </a>
      <br>
      <br>
      <ul class="menu-item">
        <a href="#" data-toggle="stooltip" title="خروج"> <li class="mitem"> <i class="fas fa-sign-out" aria-hidden="true"></i> </li> </a>
      </ul>
    @endguest
  </div>
</div>
