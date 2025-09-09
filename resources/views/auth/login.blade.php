@props(['title' => 'Login'])

<x-guest :$title>

  <div class="container">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Welcome Back</h1>
        <p>Sign in to your account</p>
      </div>

      @error('login')
        <x-status-error-component message="{{ $message }}" />
      @enderror

      <form class="auth-form form-with-loader" id="loginForm" method="POST" action="{{ route('login.attempt') }}">
        @csrf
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
        <x-form-loader-component />
        <button type="submit" class="btn btn-primary"> Sign In </button>
      </form>

      <div class="auth-links">
        <a href="{{ route('password.request') }}">Forgot your password?</a>
        <p>Don't have an account? <a href="{{ route('signup') }}">Sign up</a></p>
      </div>
    </div>
  </div>

</x-guest>
