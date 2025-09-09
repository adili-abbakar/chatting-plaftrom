@props(['user'])


<div class="profile-section">
  <h2>Change Password</h2>
  <form class="profile-form  form-with-loader" id="changePasswordForm" method="POST"
    action="{{ route('profile.password.update', $user) }}">
    @csrf
    <div class="form-group">
      <label for="currentPassword">Current Password</label>
      <div class="password-input">

        <input @error('current_password') class="form-group-input-error" @enderror type="password" id="currentPassword"
          name="current_password">
        <button type="button" class="toggle-password" onclick="togglePassword('currentPassword')">
          <span class="eye-icon">👁️</span>
        </button>
      </div>
      @error('current_password')
        <span>{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group">
      <label for="newPasswordProfile">New Password</label>
      <div class="password-input">
        <input @error('password') class="form-group-input-error" @enderror type="password" id="newPasswordProfile"
          name="password">
        <button type="button" class="toggle-password" onclick="togglePassword('newPasswordProfile')">
          <span class="eye-icon">👁️</span>
        </button>
      </div>
      @error('password')
        <span>{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group">
      <label for="confirmNewPasswordProfile">Confirm New Password</label>
      <div class="password-input">
        <input @error('password_confirmation') class="form-group-input-error" @enderror type="password"
          id="confirmNewPasswordProfile" name="password_confirmation">
        <button type="button" class="toggle-password" onclick="togglePassword('confirmNewPasswordProfile')">
          <span class="eye-icon">👁️</span>
        </button>
      </div>
      @error('password_confirmation')
        <span>{{ $message }}</span>
      @enderror
    </div>

    <x-form-loader-component />
    <button type="submit" class="btn btn-primary">Change Password</button>
  </form>
</div>
