<x-app title="Chat">
                  <div class="chat-name">
                    @php
                      $partner = $chat->users->where('id', '!=', auth()->id())->first();
                    @endphp
                    {{ $partner ? $partner->name : $chat->name ?? 'Unknown Chat' }}
                  </div>

                </div>
                <div class="chat-preview">
                  {{ $chat->messages()->latest()->first()->body ?? 'No Messages Yet' }}
                </div>
              </div>
            </a>
        @if ($chat)
          @if ($chat->isPrivate)
            @php
              $partner = $chat->users->where('id', '!=', auth()->id())->first();
            @endphp
            {{ $partner ? $partner->name : 'Unknown User' }}
          @else
            {{ $chat->name ?? 'Unnamed Group' }}
          @endif
        @else
          Select a chat
        @endif
        </h3>
      <div class="chat-messages">
        @if (!$chat)
          <p>Select a chat to start messaging</p>
        @elseif($messages->isEmpty())
          <p>No messages yet</p>
            <div class="message {{ $message->user->id === auth()->id() ? 'auth-user-message' : '' }}">
                <span
                  class="message-sender">{{ $message->user->id === auth()->id() ? 'You' : $message->user->name }}</span>
                <span class="message-time">{{ $message->created_at->diffForHumans() }}</span>
              <div class="message-content">{{ $message->body }}</div>

      @if ($chat)
        <form action="{{ route('message.send', $chat->id) }}" method="POST" class="chat-input">
          @csrf
          <input type="text" name="body" placeholder="Type a message...">
          <button type="submit">Send</button>
        </form>
      @endif
