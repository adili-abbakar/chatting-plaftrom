@props(['title' => 'Profile', 'user'])

<x-app :$title>

  <div class="main-container">
    <div class="profile-container">
      <div class="profile-header">
        <h1>Profile Settings</h1>
        <p>Manage your account information </p>
      </div>

      <x-profile-update-component :$user />

      <x-profile-password-update-component :$user />

      <div class="profile-section danger-section">
        <h2>Danger Zone</h2>
        <p>Once you delete your account, there is no going back. Please be certain.</p>
        <button class="btn btn-danger" onclick="confirmDelete()">Delete Account</button>
      </div>
    </div>
  </div>
</x-app>

Lorem ipsum dolor sit amet consectetur, adipisicing elit. Molestiae eligendi magni veritatis dolorum expedita sit omnis illo, sunt est, vitae fugit eum eius at sequi qui quis. Neque, doloremque sequi!
