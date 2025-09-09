@props(['title' => 'Reset Password', 'email', 'token'])


<x-guest :$title>
  <div class="container">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Reset Password</h1>
        <p>Enter your new password</p>
      </div>

      <form class="auth-form  form-with-loader" id="resetPasswordForm" method="POST"
        action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="token" value="{{ $token }}">

        @error('email')
          <x-status-error-component message="{{ $message }}" />
        @enderror


        <div class="form-group">
          <label for="newPassword">New Password</label>
          <div class="password-input">
            <input @error('password') class="form-group-input-error" @enderror type="password" id="newPassword"
              name="password">
            <button type="button" class="toggle-password" onclick="togglePassword('newPassword')">
              <span class="eye-icon">👁️</span>
            </button>
          </div>
          @error('password')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="confirmNewPassword">Confirm New Password</label>
          <div class="password-input">
            <input @error('password_confirmation') class="form-group-input-error" @enderror type="password"
              id="confirmNewPassword" name="password_confirmation">
            <button type="button" class="toggle-password" onclick="togglePassword('confirmNewPassword')">
              <span class="eye-icon">👁️</span>
            </button>
          </div>

          @error('password_confirmation')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <x-form-loader-component />

        <button type="submit" class="btn btn-primary">Reset Password</button>
      </form>

      <div class="auth-links">
        <p><a href="{{ route('login') }}">Back to Sign In</a></p>
      </div>
    </div>
  </div>
</x-guest>
