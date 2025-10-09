<x-app title="Danger Zone">

  <div class="main-container">
    <div class="profile-section danger-section">
      <h2>Danger Zone</h2>
      <p>Once you leave the group, there is no going back. Please be certain.</p>
      <p>You can only go back if you are added to the group again.</p>

      <form action="{{ route('group.leave', $chat) }}" method="post">
        @csrf
        <input type="submit" class="btn btn-danger"Leave Group />
      </form>
    </div>
  </div>
</x-app>
