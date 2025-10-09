@props(['chat'])

<div class="chat-header">
  <div class="chat-back-icon">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-back" width="20" height="20" viewBox="0 0 24 24"
      aria-hidden="false" role="img">
      <title>Back</title>
      <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        d="M19 12H5M12 19L5 12l7-7" />
    </svg>
  </div>
  <div class="name-icon-container">
    @if ($chat)
      <img src="/images/download.jpeg" alt="chat-icon">
    @endif
    <h3 class="select-chat">
      {{ $chat
          ? ($chat->isPrivate
              ? $chat->users->where('id', '!=', auth()->id())->first()->name
              : $chat->name)
          : 'Select a chat' }}
    </h3>
  </div>
  @if ($chat)
    <div class="chat-menu-icon">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-menu-vertical" width="20" height="20"
        viewBox="0 0 24 24" aria-hidden="false" role="img">
        <title>Menu</title>
        <circle cx="12" cy="5" r="1.8" fill="currentColor" />
        <circle cx="12" cy="12" r="1.8" fill="currentColor" />
        <circle cx="12" cy="19" r="1.8" fill="currentColor" />
      </svg>

    </div>
  @endif

</div>
