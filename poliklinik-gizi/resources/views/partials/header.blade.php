<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">
      Puskesmas Korpri Kubu Raya
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Menu kiri -->
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">
            Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('layanan*') ? 'active fw-bold' : '' }}" href="{{ route('layanan') }}">
            Layanan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('tentangkami') ? 'active fw-bold' : '' }}" href="{{ route('tentangkami') }}">
            Tentang Kami
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
            Dashboard
          </a>
        </li>
      </ul>

      <!-- Menu kanan -->
      <ul class="navbar-nav ms-auto">
        {{-- Jika belum login --}}
        @guest
          <li class="nav-item me-2">
            <a class="btn btn-outline-primary" href="{{ route('login') }}">
              Login
            </a>
          </li>
          <li class="nav-item">
            <a class="btn btn-primary" href="{{ route('register') }}">
              Register
            </a>
          </li>
        @endguest

        {{-- Jika sudah login --}}
        @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-bold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="dropdown-item">Logout</button>
                </form>
              </li>
            </ul>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
