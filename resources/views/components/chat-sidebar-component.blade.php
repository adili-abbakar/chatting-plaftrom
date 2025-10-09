@props(['chat', 'privateChats', 'groupChats'])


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
          <div class="chat-item  {{ $chat && $chat->id === $privateChat->id ? 'active-chat' : '' }}">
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
           <x-icons.plus-svg-icon />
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
