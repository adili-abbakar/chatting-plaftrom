@props(['title' => 'Forgot Password'])


<x-guest :$title>
  <div class="container">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Forgot Password</h1>
        <p>Enter your email to receive a reset link</p>
      </div>

      <form class="auth-form form-with-loader" id="forgotPasswordForm" method="POST"
        action="{{ route('password.email') }}">
        @csrf
        <div class="form-group">
          <label for="email">Email</label>
          <input @error('email') class="form-group-input-error" @enderror type="email" id="email" name="email">
          @error('email')
            <span>{{ $message }}</span>
          @enderror
        </div>

        <x-form-loader-component />
        <button type="submit" class="btn btn-primary">Send Reset Link</button>
      </form>

      <div class="auth-links">
        <p>Remember your password? <a href="{{ route('login') }}">Sign in</a></p>
      </div>
    </div>
  </div>
</x-guest>
