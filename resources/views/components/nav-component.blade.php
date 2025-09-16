<nav class="navbar">
  <div class="nav-container">
    <div class="nav-brand">MyApp</div>

    <div class="nav-links">
      <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Dashboard</a>
      <a href="{{ route('chat') }}" class="nav-link {{ request()->routeIs('chat') ? 'active' : '' }}">Chat</a>
      <a href="{{ route('users') }}" class="nav-link {{ request()->routeIs('users') ? 'active' : '' }}">Users</a>
      <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
      <a href="{{ route('post.index') }}"
        class="nav-link {{ request()->routeIs('post.index') ? 'active' : '' }}">Post</a>

    </div>

    <div class="nav-buttons">
      @auth
        {{-- <button title="Navigation Links Dropdown" class="btn hambuger-menu-icon-btn drop-down-btn"><img
            class="hambuger-menu-icon" src="/icons/hamburger-menu.svg" alt=""></button>
        <form class="logout-form form-with-loader" method="POST" action="{{ route('logout') }}" class="nav-link">
          @csrf
          <x-form-loader-component />
          <button type="submit" class="btn">Logout</button>
        </form>
 --}}
        <div class="nav-user-avatar-ctn">
          <img class="nav-user-avatar" src="/images/FB_IMG_17116841657871602.jpg" alt="">
          <div class="nav-user-name">{{ auth()->user()->name }}</div>
        </div>

      @endauth
      @guest
        <a href="{{ route('login') }}">
          <button class="btn btn-primary">Login</button>
        </a>

        <a href="{{ route('signup') }}">
          <button class="btn">Sign Up</button>
        </a>
      @endguest
    </div>

  </div>
  @auth
    <div class="nav-menu-ctn" title="Navigation Links Dropdown">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-menu" width="24" height="24" viewBox="0 0 24 24"
        aria-hidden="false" role="img">
        <title>Menu</title>
        <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          d="M3 6h18M3 12h18M3 18h18" />
      </svg>

    </div>
  @endauth
</nav>
<div class="drop-down">

  <a href="{{ route('home') }}" class="drop-down-link {{ request()->routeIs('home') ? 'active' : '' }}">Dashboard</a>
  <a href="{{ route('chat') }}" class="drop-down-link {{ request()->routeIs('chat') ? 'active' : '' }}">Chat</a>
  <a href="{{ route('users') }}" class="drop-down-link {{ request()->routeIs('chat') ? 'active' : '' }}">Users</a>

  <a href="{{ route('profile') }}"
    class="drop-down-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
  <a href="{{ route('post.index') }}"
    class="drop-down-link {{ request()->routeIs('post.index') ? 'active' : '' }}">Post</a>
  <form action="{{ route('logout') }}" method="POST" class="nav-logout-form drop-down-link">
    @csrf
    <button>Logout</button>
  </form>
  @guest

    <a href="{{ route('login') }}" class="drop-down-link"> Login </a>
    <a href="{{ route('login') }}" class="drop-down-link"> Sign Up </a>
  @endguest
</div>
