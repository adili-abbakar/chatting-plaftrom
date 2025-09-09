@props(['title' => 'Users'])


<x-app :$title>
  <div class="main-container">
    <div class="post-container">
      <div class="profile-header">
        <h1>Users</h1>
        <p>Find your conversation patner </p>
      </div>

      <div>
        <form class="search-bar" action="{{ route('users.search') }}" method="GET">
          <input type="search" name="search_query" value="{{ request('search_query') }}" placeholder="Search User">
          <button name="submit" type="submit">img</button>
        </form>
      </div>

      <div class="users-list">
        @if (count($users) > 0)
          @foreach ($users as $user)
            <div class="user-card">
              <div class="user-avatar-ctn"><img class="user-avatar" src="./images/FB_IMG_17116841657871602.jpg"
                  alt="User Avatar"></div>
              <div class="inner-user-card">
                <div class="user-name">{{ $user->name }}</div>
                <small>{{ $user->bio }}</small>
              </div>
              <div class="btn-container">
                <a href="{{ route('chat.private', $user) }}">
                  <button class="btn btn-primary">Start Conversation</button>
                </a>
              </div>
            </div>
          @endforeach
        @else
          <p class="not-found">No User Found</p>
        @endif
      </div>


      
        {{ $users->onEachSide(1)->withQueryString()->links('pagination') }}


    </div>
  </div>
</x-app>
