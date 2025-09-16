{{-- resources/views/chat/index.blade.php --}}
<x-app title="Chat">
  <div class="chat-container">
    {{-- Sidebar --}}
    <div class="chat-sidebar">
      <div class="chat-tabs">
        <button class="tab-btn active private-chats-btn">Private</button>
        <button class="tab-btn group-chats-btn">Groups</button>
      </div>

      <div class="chat-list" id="chatList">
        {{-- Private Chats --}}
        <div class="private-chats">
          @foreach ($privateChats as $privateChat)
            <a class="chat-link" href="{{ route('chat.show', $privateChat->id) }}">
              <div class="chat-item {{ $chat && $chat->id === $privateChat->id ? 'active-chat' : '' }}">
                <img class="chat-item-avatar" src="/images/FB_IMG_17116841657871602.jpg" alt="user-avart">
                <div class="chat-item-inner-container">
                  <div class="chat-name">
                    {{ $privateChat->users->where('id', '!=', auth()->id())->first()->name }}
                  </div>
                  <div class="chat-preview">
                    {{ Illuminate\Support\Str::limit($privateChat->messages()->latest()->first()->body ?? 'No Messages Yet', 15, '  ...') }}
                  </div>
                </div>
              </div>
            </a>
          @endforeach
        </div>


        {{-- Group Chats --}}
        <div class="group-chats hidden">
          <a class="chat-link" href="{{ route('group.create') }}">
            <div class="chat-item ">
              <div class="chat-name create-group">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                  aria-labelledby="plusCircleTitle" role="img">
                  <title id="plusCircleTitle">Add item</title>
                  <circle cx="12" cy="12" r="10" fill="currentColor" />
                  <path d="M12 8v8M8 12h8" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span>
                  Create Group
                </span>
              </div>


            </div>
          </a>

          @foreach ($groupChats as $group)
            <a class="chat-link" href="{{ route('chat.show', $group->id) }}">
              <div class="chat-item {{ $chat && $chat->id === $group->id ? 'active-chat' : '' }}">
                <img class="chat-item-avatar" src="/images/download.jpeg" alt="user-avart">
                <div class="chat-item-inner-container">
                  <div class="chat-name">{{ $group->name }}</div>
                  <div class="chat-preview">
                    {{ Illuminate\Support\Str::limit($group->messages()->latest()->first()->body ?? 'No Messages Yet', 20, ' ...') }}
                  </div>
                </div>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Chat Main --}}
    <div class="chat-main">
      <div class="chat-header">
        <div class="chat-back-icon">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-back" width="20" height="20"
            viewBox="0 0 24 24" aria-hidden="false" role="img">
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

      {{-- Chat Messages --}}
      <div class="chat-messages">
        @if (!$chat)
          <p class="not-found">Select a chat to start messaging</p>
        @elseif($messages->isEmpty())
          <p>No messages yet</p>
        @else
          @foreach ($messages as $message)
            <div class="message {{ $message->user->id === auth()->id() ? 'auth-user-message' : '' }}">
              <div class="message-header">
                @if (!$chat->isPrivate)
                  <span class="message-sender">
                    {{ $message->user->id === auth()->id() ? 'You' : $message->user->name }}
                  </span>
                @endif
              </div>
              <div class="message-content">
                <div> {{ $message->body }} </div>
                <span class="message-time">{{ $message->created_at->diffForHumans() }}</span>
              </div>

            </div>
          @endforeach
        @endif
      </div>

      {{-- Message Input --}}
      @if ($chat)
        <form action="{{ route('message.send', $chat->id) }}" method="POST" class="chat-input">
          @csrf
          <input type="text" name="body" placeholder="Type a message..." autocomplete="off">
          <button type="submit">Send</button>
        </form>
      @endif
    </div>
  </div>
</x-app>
