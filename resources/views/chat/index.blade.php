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
                <div class="chat-name">
                  {{ $privateChat->users->where('id', '!=', auth()->id())->first()->name }}
                </div>
                <div class="chat-preview">
                  {{ $privateChat->messages()->latest()->first()->body ?? 'No Messages Yet' }}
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
                <div class="chat-name">{{ $group->name }}</div>
                <div class="chat-preview">
                  {{ $group->messages()->latest()->first()->body ?? 'No Messages Yet' }}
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
        <h3 class="select-chat">
          {{ $chat
              ? ($chat->isPrivate
                  ? $chat->users->where('id', '!=', auth()->id())->first()->name
                  : $chat->name)
              : 'Select a chat' }}
        </h3>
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
