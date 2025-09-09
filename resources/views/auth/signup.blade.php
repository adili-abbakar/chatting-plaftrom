@props(['title' => 'Sign Up'])

<x-guest :$title>

  <div class="container">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Create Account</h1>
        <p>Join us today</p>
      </div>

      <form class="auth-form  form-with-loader" id="registerForm" method="POST" action"{{ route('signup.store') }}">
        @csrf

        <div class="form-group">
          <label for="name">Full Name</label>
          <input @error('name') class="form-group-input-error" @enderror type="text" id="name" name="name"
            value="{{ old('name') }}">
          @error('name')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input @error('email') class="form-group-input-error" @enderror type="email" id="email" name="email"
            value="{{ old('email') }}">
          @error('email')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-input">
            <input @error('password') class="form-group-input-error" @enderror type="password" id="password"
              name="password">
            <button type="button" class="toggle-password" onclick="togglePassword('password')">
              <span class="eye-icon">👁️</span>
            </button>
          </div>
          @error('password')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="confirmPassword">Confirm Password</label>
          <div class="password-input">
            <input @error('password_confirmation') class="form-group-input-error" @enderror type="password"
              id="confirmPassword" name="password_confirmation">
            <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
              <span class="eye-icon">👁️</span>
            </button>
          </div>
          @error('password_confirmation')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <x-form-loader-component />

        <button type="submit" class="btn btn-primary">Create Account</button>
      </form>

      <div class="auth-links">
        <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
      </div>
    </div>
  </div>
</x-guest>
