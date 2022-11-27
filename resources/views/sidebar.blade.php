<div class="sidebar">
  <div class="logo">
    <img src="{{asset('img/logo64.png')}}" width="54px" alt="">
  </div>
  <hr class="v2">
  <ul class="menu-item">
    <a href="{{route('home')}}" data-bs-toggle="tooltip" data-bs-placement="right" title="خانه"> <li class="mitem"> <i class="fas fa-home" aria-hidden="true"></i> </li> </a>
    <a href="{{route('shop')}}" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <li class="mitem"> <i class="fas fa-shopping-cart" aria-hidden="true"></i> </li> </a>
    <a href="https://discord.gg/TwrkV7G" target="_blank" data-bs-toggle="tooltip" data-bs-placement="right" title="فروشگاه"> <li class="mitem"> <i class="fab fa-discord" aria-hidden="true"></i> </li> </a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="right" title="قوانین"> <li class="mitem"> <i class="fas fa-book" aria-hidden="true"></i> </li> </a>
  </ul>
  <div class="user-panel">
    @guest
      <a href="{{route('login')}}" style="color: #c6c6c6;">
        ورود / ثبت نام
      </a>
    @else
    <li class="nav-item dropdown">
        <a id="userDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
            <i class="far fa-user" aria-hidden="true"></i>
        </a>

        <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="userDropdown">
            <a class="dropdown-item" href="{{ route('logout') }}">
                <i class="far fa-eye" aria-hidden="true"></i> نمایش پروفایل
            </a>
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out" aria-hidden="true"></i> {{ __('خروج') }}
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </li>
    @endguest
  </div>
</div>
