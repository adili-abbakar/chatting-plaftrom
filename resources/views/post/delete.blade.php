@props(['title' => 'Delete Account', 'user'])


<x-guest :$title>
  <div class="container">
    <div class="auth-card danger-card">
      <div class="auth-header">
        <h1>Delete Account</h1>
        <p class="danger-text">This action cannot be undone. Please enter your password to confirm.</p>
      </div>

      <form class="auth-form form-with-loader" id="deleteAccountForm" method="POST"
        action="{{ route('profile.destroy', $user) }}">
        @csrf
        @method('DELETE')

        <div class="form-group">
          <label for="confirmPassword">Password</label>
          <div class="password-input">
            <input @error('current_password') class="form-group-input-error" @enderror type="password"
              id="confirmPassword" name="current_password">
            <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
              <span class="eye-icon">👁️</span>
            </button>
          </div>
          @error('current_password')
            <span>{{ $message }}</span>
          @enderror
        </div>
        <x-form-loader-component />

        <button type="submit" class="btn btn-danger">Confirm Deletion</button>
      </form>

      <div class="auth-links">
        <p><a onclick="window.history.back()">Cancel</a></p>
      </div>
    </div>
  </div>
</x-guest>
