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
      <x-chat-header-component :$chat />
      <x-chat-menu-component :$chat :$commonGroups />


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
          <button type="submit"><svg fill="#000000" viewBox="0 0 32 32" width="17" hieght="17" id="Outlined"
              xmlns="http://www.w3.org/2000/svg" stroke="#000000">
              <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
              <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
              <g id="SVGRepo_iconCarrier">
                <title></title>
                <g id="Fill">
                  <path
                    d="M28.11,13.32,2.13,2.1,7.44,14.85a3.05,3.05,0,0,1,0,2.3L2.13,29.88l26-11a3,3,0,0,0,0-5.51ZM27.31,17,5.87,26.12l3.41-8.2A4.42,4.42,0,0,0,9.56,17H20V15H9.56a4.42,4.42,0,0,0-.28-.92L5.87,5.9l21.45,9.25a1,1,0,0,1,.6.92A1,1,0,0,1,27.31,17Z">
                  </path>
                </g>
              </g>
            </svg></button>
        </form>
      @endif
    </div>
  </div>
</x-app>
