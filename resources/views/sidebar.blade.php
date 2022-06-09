<div class="sidebar">
  <div class="logo">
    <img src="{{asset('img/logo64.png')}}" width="54px" alt="">
  </div>
  <hr class="v2">
  <ul class="menu-item">
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="right" title="خانه"> <li class="mitem"> <i class="fas fa-home" aria-hidden="true"></i> </li> </a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <li class="mitem"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </li> </a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="right" title="آموزش"> <li class="mitem"> <i class="fas fa-newspaper" aria-hidden="true"></i> </li> </a>
  </ul>
  <div class="user-panel">
    @guest
      <a href="#">
        <span class="fa-stack fa-md" data-bs-toggle="tooltip" data-bs-placement="right" title="ثبت نام">
          <i class="fas fa-circle fa-stack-2x" style="color: #222222;"></i>
          <i class="fas fa-user-plus fa-stack-1x" style="color: #9f9f9f"></i>
        </span>
      </a>
      <br>
      <br>
      <a href="#">
        <span class="fa-stack fa-md" data-bs-toggle="tooltip" data-bs-placement="right" title="ورود">
          <i class="fas fa-circle fa-stack-2x" style="color: #222222;"></i>
          <i class="fas fa-sign-in fa-stack-1x" style="color: #9f9f9f"></i>
        </span>
      </a>
    @else
      <a href="#">
        <span class="user-avatar" data-bs-toggle="tooltip" data-bs-placement="right" title="{{Auth::user()->name}} {{Auth::user()->family}}" style="top: 25px;">
          @php
            $fc = strtoupper(substr(Auth::user()->email, 0, 1));
          @endphp
          {{$fc}}
        </span>
      </a>
    @endguest
  </div>
</div>
