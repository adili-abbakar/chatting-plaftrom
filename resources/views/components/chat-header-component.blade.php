@props(['chat', 'commonGroups'])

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


@if ($chat)
  <div class="chat-details-container">
    <div class="chat-details-main-container">
      <div class="chat-details-cancle-btn">
        <svg width="20px" height="20px" viewBox="0 0 512 512" version="1.1" xmlns="http://www.w3.org/2000/svg"
          xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000">
          <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
          <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
          <g id="SVGRepo_iconCarrier">
            <title>cancel</title>
            <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
              <g id="work-case" fill="#000000" transform="translate(91.520000, 91.520000)">
                <polygon id="Close"
                  points="328.96 30.2933333 298.666667 1.42108547e-14 164.48 134.4 30.2933333 1.42108547e-14 1.42108547e-14 30.2933333 134.4 164.48 1.42108547e-14 298.666667 30.2933333 328.96 164.48 194.56 298.666667 328.96 328.96 298.666667 194.56 164.48">
                </polygon>
              </g>
            </g>
          </g>
        </svg>

      </div>
      <div class="chat-detials-main-container">
        <div class="chat-details-avatar">
          <img src="/images/download.jpeg" alt="chat-avatar">
        </div>
        <div class="chat-details-info-container">
          <div class="chat-details-name"><b>
              {{ $chat
                  ? ($chat->isPrivate
                      ? $chat->users->where('id', '!=', auth()->id())->first()->name
                      : $chat->name)
                  : 'No Chat Selected' }}
            </b>
          </div>

          {{-- Private Chats details --}}
          @if ($chat->isPrivate)
            <div class="chat-details-email-bio-container">
              <div class="chat-detials-email">Email: {{ $chat->users->where('id', '!=', auth()->id())->first()->email }}
              </div>
              <div class="chat-detials-bio">Bio:
                {{ $chat->users->where('id', '!=', auth()->id())->first()->bio ?? 'Null' }} </div>
            </div>
            <div class="chat-details-groups-membership-in-common">
              <h3>Common Groups</h4>
                <div class="groups-in-common">
                  @if ($commonGroups->isEmpty())
                    <div class="groups-in-common-null">
                      You don't share any group in common
                    </div>
                  @else
                    @foreach ($commonGroups as $group)
                      <div class="group-in-common"> <img src="/images/download.jpeg" alt="group-icon">
                        <span>{{ $group->name }}</span>
                      </div>
                    @endforeach
                  @endif

                </div>
            </div>
            {{-- Group Chat Details --}}
          @else
            <div class="chat-details-email-bio-container">
              <div class="chat-details-user-title"> <b>User Role: </b>
                {{ $chat->users->where('id', auth()->id())->first()->role === 'admin' ? 'Admin' : 'Normal' }}</div>
            </div>
            <h3>Members ({{ count($chat->users) }})</h3>
            <div class="chat-details-group-members">
              @foreach ($chat->users as $user)
                <div class="chat-details-group-member">

                  <img src="/images/download.jpeg" alt="{{ $user->name }} avatar">
                  <div class="chat-details-group-member-details">
                    @if ($user->id === auth()->id())
                      <div class="chat-details-group-member-name">{{ 'Me' }}</div>
                    @else
                      <div class="chat-details-group-member-name">{{ $user->name }}</div>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>

            <hr>
            <div class="chat-details-groups-membership-in-common">
              <div class="groups-in-common">
                {{-- @if ($chat->users->where('id', auth()->id())->first()->role === 'admin') --}}
                <div class="group-in-common add-member">
                  <div><svg width="20px" height="20px" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg" stroke="#000000">

                      <g id="SVGRepo_bgCarrier" stroke-width="0" />

                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" />

                      <g id="SVGRepo_iconCarrier">
                        <path d="M17 10H20M23 10H20M20 10V7M20 10V13" stroke="#3ce03c" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M1 20V19C1 15.134 4.13401 12 8 12V12C11.866 12 15 15.134 15 19V20" stroke="#3ce03c"
                          stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                          d="M8 12C10.2091 12 12 10.2091 12 8C12 5.79086 10.2091 4 8 4C5.79086 4 4 5.79086 4 8C4 10.2091 5.79086 12 8 12Z"
                          stroke="#3ce03c" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                    </svg></div>
                  <span>Add Member</span>
                </div>
                <div class="group-in-common edit-group">
                  <div><svg fill="#0000ff" width="20px" height="20px" viewBox="0 0 32 32" version="1.1"
                      xmlns="http://www.w3.org/2000/svg">

                      <g id="SVGRepo_bgCarrier" stroke-width="0" />

                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" />

                      <g id="SVGRepo_iconCarrier">
                        <title>pen</title>
                        <path
                          d="M31.25 7.003c0-0 0-0.001 0-0.001 0-0.346-0.14-0.659-0.365-0.886l-5-5c-0.227-0.226-0.539-0.366-0.885-0.366s-0.658 0.14-0.885 0.366v0l-20.999 20.999c-0.146 0.146-0.256 0.329-0.316 0.532l-0.002 0.009-2 7c-0.030 0.102-0.048 0.22-0.048 0.342 0 0.691 0.559 1.251 1.25 1.252h0c0.126-0 0.248-0.019 0.363-0.053l-0.009 0.002 6.788-2c0.206-0.063 0.383-0.17 0.527-0.311l-0 0 21.211-21c0.229-0.226 0.37-0.539 0.371-0.886v-0zM8.133 26.891l-4.307 1.268 1.287-4.504 14.891-14.891 3.219 3.187zM25 10.191l-3.228-3.196 3.228-3.228 3.229 3.228z" />
                      </g>

                    </svg></div>
                  <span>Edit Group</span>
                </div>
                <div class="group-in-common remove-user">
                  <div>
                    <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg">

                      <g id="SVGRepo_bgCarrier" stroke-width="0" />

                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" />

                      <g id="SVGRepo_iconCarrier">
                        <g clip-path="url(#clip0)">
                          <path
                            d="M18.6213 12.1213L20.7426 10M22.864 7.87868L20.7426 10M20.7426 10L18.6213 7.87868M20.7426 10L22.864 12.1213"
                            stroke="#ff0000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M1 20V19C1 15.134 4.13401 12 8 12V12C11.866 12 15 15.134 15 19V20" stroke="#ff0000"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                          <path
                            d="M8 12C10.2091 12 12 10.2091 12 8C12 5.79086 10.2091 4 8 4C5.79086 4 4 5.79086 4 8C4 10.2091 5.79086 12 8 12Z"
                            stroke="#ff0000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                          <clipPath id="clip0">
                            <rect width="24" height="24" fill="white" />
                          </clipPath>
                        </defs>
                      </g>

                    </svg>
                  </div>
                  <span>Remove Member</span>
                </div>
                {{-- @endif --}}
                <div class="group-in-common leave-group">
                  <div>
                    <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg">

                      <g id="SVGRepo_bgCarrier" stroke-width="0" />

                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" />

                      <g id="SVGRepo_iconCarrier">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M2 6.5C2 4.01472 4.01472 2 6.5 2H12C14.2091 2 16 3.79086 16 6V7C16 7.55228 15.5523 8 15 8C14.4477 8 14 7.55228 14 7V6C14 4.89543 13.1046 4 12 4H6.5C5.11929 4 4 5.11929 4 6.5V17.5C4 18.8807 5.11929 20 6.5 20H12C13.1046 20 14 19.1046 14 18V17C14 16.4477 14.4477 16 15 16C15.5523 16 16 16.4477 16 17V18C16 20.2091 14.2091 22 12 22H6.5C4.01472 22 2 19.9853 2 17.5V6.5ZM18.2929 8.29289C18.6834 7.90237 19.3166 7.90237 19.7071 8.29289L22.7071 11.2929C23.0976 11.6834 23.0976 12.3166 22.7071 12.7071L19.7071 15.7071C19.3166 16.0976 18.6834 16.0976 18.2929 15.7071C17.9024 15.3166 17.9024 14.6834 18.2929 14.2929L19.5858 13L11 13C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11L19.5858 11L18.2929 9.70711C17.9024 9.31658 17.9024 8.68342 18.2929 8.29289Z"
                          fill="#ff0000" />
                      </g>

                    </svg>
                  </div>
                  <span>Leave Group</span>
                </div>
              </div>
            </div>

          @endif
        </div>
      </div>
    </div>
  </div>
@endif
