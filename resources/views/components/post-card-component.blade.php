@props(['post', 'buttons' => '', 'updateForm' => '', 'deletePost' => ''])

<div class="post-card">
  <div class="post-header">
    <div class="post-title-ctn">
      <h3 class="post-title">{{ $post->user->name }}</h3>
      <span class="post-time">{{ $post->created_since() }}</span>
    </div>

  </div>
  <div class="post-content">{{ $post->content }}</div>
  {{ $buttons }}
  {{ $updateForm }}
  {{ $deletePost }}

</div>
