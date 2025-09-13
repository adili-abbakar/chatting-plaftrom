<x-app title="Group Creation">

  <div class="main-container">
    <div class="profile-container">
      <div class="profile-header">
        <h1>Create Group</h1>
        <p>Manage group users asccess </p>
      </div>

      <div class="profile-section">
        <h2>Create Group</h2>
        <form class="profile-form  form-with-loader" id="profileForm" method="POST" action="{{ route('group.create.store') }}">
          @csrf
          <div class="form-group">
            <label for="profileName">Name</label>
            <input @error('name') class="form-group-input-error" @enderror type="text" id="profileName"
              name="name" value="">
            @error('name')
              <span>{{ $message }}</span>
            @enderror
          </div>


          <div class="form-group form-option-main-container">
            <label>Select Members:</label>
            @foreach ($users as $user)
                <label class="form-option">
                  <span>
                    {{ $user->name }}
                  </span>
                  <input type="checkbox" name="members[]" value="{{ $user->id }}">
                </label>
              {{-- </div> --}}
            @endforeach
          </div>

          <x-form-loader-component />

          <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</x-app>
