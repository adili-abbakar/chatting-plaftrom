@props(['user'])


<div class="profile-section">
  <h2>Personal Information</h2>
  <form class="profile-form  form-with-loader" id="profileForm" method="POST"
    action="{{ route('profile.update', $user) }}">
    @csrf
    <div class="form-group">
      <label for="profileName">Name</label>
      <input @error('name') class="form-group-input-error" @enderror type="text" id="profileName" name="name"
        value="{{ old('name') ? old('name') : $user->name }}">
      @error('name')
        <span>{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group">
      <label for="profileEmail">Email</label>
      <input @error('email') class="form-group-input-error" @enderror type="email" id="profileEmail" name="email"
        value="{{ old('email') ? old('email') : $user->email }}">
      @error('email')
        <span>{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group">
      <label for="profileBio">Bio</label>
      <textarea id="profileBio" name="bio" @error('bio') class="form-group-input-error" @enderror rows="4"
        placeholder="Tell us about yourself... (OPTIONAL)">{{ old('bio') ? old('bio') : $user->bio }}</textarea>
      @error('bio')
        <span>{{ $message }}</span>
      @enderror
    </div>


    <x-form-loader-component />

    <button type="submit" class="btn btn-primary">Save Changes</button>
  </form>
</div>
