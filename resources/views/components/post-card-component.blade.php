@props(['post', 'buttons' => '', 'updateForm' => '', 'deletePost' => ''])

<div class="post-card">
  <div class="post-header">
    <div class="post-title-ctn">
      <div class="post-card-avatar-container">
        <img class="post-card-avatar" src="images/FB_IMG_17116841657871602.jpg" alt="user-avatar">
        <div class="post-card-name-container">
          <h3 class="post-title">{{ $post->user->name }}</h3>
          <small>{{ Illuminate\Support\Str::limit($post->user->bio, 20, '  ...') }}</small>
        </div>
      </div>
      <span class="post-time">{{ $post->created_since() }}</span>
    </div>

  </div>
  <div class="post-content">{{ $post->content }}</div>
  {{ $buttons }}
  {{ $updateForm }}
  {{ $deletePost }}

</div>
