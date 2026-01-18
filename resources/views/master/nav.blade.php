<nav class="site-nav">
  <div class="container">
    <div class="menu-bg-wrap">
      <div class="site-navigation">
        <a href="{{ route('properties.index') }}" class="logo m-0 float-start">Dream Home MN</a>

        <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
          <!-- Нүүр -->
          <li class="{{ request()->routeIs('properties.index') ? 'active' : '' }}">
            <a href="{{ route('properties.index') }}">Нүүр</a>
          </li>

          <!-- Properties Dropdown -->
          <li class="has-children {{ request()->routeIs('property.*') ? 'active' : '' }}">
            <a href="{{ route('properties.index') }}">Үл хөдлөх</a>
            <ul class="dropdown">
              <li><a href="{{ route('properties.index') }}">Худалдан авах</a></li>
              <li>
                @auth
                  @if(auth()->user()->role === 'agent' || auth()->user()->role === 'admin')
                    <a href="{{ route('properties.create') }}">Зар оруулах</a>
                  @else
                    <a href="{{ route('login') }}">Зар оруулах</a>
                  @endif
                @else
                  <a href="{{ route('login') }}">Зар оруулах</a>
                @endauth
              </li>
              <!-- removed placeholder nested dropdown -->
            </ul>
          </li>

          <!-- Үйлчилгээ -->
          <li><a href="{{ route('services.index') }}">Үйлчилгээ</a></li>

          <!-- Бидний тухай -->
          <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
            <a href=" {{ route('about.index') }}">Бидний тухай</a>
          </li>

          <!-- Холбоо -->
          <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
            <a href="{{ route('contact.index') }}">Холбоо барих</a>
          </li>

          @guest
            <li class="{{ request()->routeIs('login') ? 'active' : '' }}">
              <a href="{{ route('login') }}">Нэвтрэх</a>
            </li>
            <li class="{{ request()->routeIs('register') ? 'active' : '' }}">
              <a href="{{ route('register') }}">Бүртгүүлэх</a>
            </li>
          @else
            @if(auth()->user()->role === 'admin')
              <li class="{{ request()->is('admin*') ? 'active' : '' }}">
                <a href="{{ route('admin.properties.pending') }}">Админ</a>
              </li>
            @endif
            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
              <a href="{{ route('dashboard') }}">Хянах самбар</a>
            </li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-logout btn btn-link p-0">Гарах</button>
              </form>
            </li>
          @endguest
        </ul>

        <a
          href="#"
          class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
          data-toggle="collapse"
          data-target="#main-navbar"
        >
          <span></span>
        </a>
      </div>
    </div>
  </div>
</nav>
