@props(['title' => 'Create Post', 'posts'])


<x-app :$title>

  <div class="main-container">
    <div class="profile-header">
      <h1>Posts</h1>
      <p>Create & Manage Your Posts</p>
    </div>

    <div class="profile-section">
      <div class="profile-header">
        <h2>Create Post</h2>
        <p>What's on your mind today?</p>
      </div>
      <x-post-form-component action="{{ route('post.store') }}" />
    </div>

    <div class="profile-header">
      <h2>My Posts</h2>
      @if (count($posts) <= 0)
        <p>You Did not post any thing yet</p>
      @endif
    </div>
    <div class="posts-feed">

      @foreach ($posts as $post)
        <div class="edit-post-container">
          <x-post-card-component :$post>
            <x-slot:buttons>
              <div class="btn-container">


                <button type="button" onclick="updatePost(this)" class="btn btn-primary">Edit</button>
                <button type="submit" onclick="deletePost(this)" class="btn btn-danger">Delete</button>

              </div>
            </x-slot:buttons>
            <x-slot:update-form>
              <div class="hidden post-edit-form">
                <x-post-form-component action="{{ route('post.update', $post) }}" value="{{ $post->content }}"
                  isUpdateForm=true />
              </div>
            </x-slot:update-form>

            <x-slot:delete-post>
              <div class="hidden post-delete-form">
                <form class="profile-form form-with-loader" method="POST" action="{{ route('post.delete', $post) }}">
                  @csrf
                  @method('DELETE')
                  <br>
                  <x-status-error-component
                    message="Are You sure You Want To Delete Your Post, This action cannot be undone." />
                  <x-form-loader-component />
                  <div class="btn-container">
                    <button class="btn btn-primary">Cancel</button>
                    <button class="btn btn-danger">Confirm</button>
                  </div>
                </form>
              </div>
            </x-slot:delete-post>

          </x-post-card-component>

        </div>
      @endforeach
    </div>

  </div>
</x-app>
