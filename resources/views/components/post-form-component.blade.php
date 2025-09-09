@props(['action', 'isUpdateForm' => false, 'value' => ''])

<form class="profile-form form-with-loader" action="{{ $action }}" method="post">

  @csrf
  <div class="form-group">
    <label for="postContent">Content</label>
    <textarea @error('content') class="form-group-input-error" @enderror id="postContent" name="content" rows="4"
      placeholder="Say it your way...">{{ old('content') ? old('content') : $value }}</textarea>
    @error('content')
      <span>{{ $message }}</span>
    @enderror
  </div>
  <x-form-loader-component />
  @if ($isUpdateForm)
    <div class="btn-container">
      <button type="button" onclick="updatedPost(this)" class="btn btn-danger">Cancel</button>
      <button type="submit" class="btn btn-primary">Update</button>
    </div>
  @else
    <button type="submit" class="btn btn-primary">Post</button>
  @endif
</form>
