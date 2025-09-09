@props(['title'])


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }} - {{ config('app.name') }}</title>
  <link rel="stylesheet" href="/css/style.css">
</head>

<body>
  @if (session('status'))
    <x-status-success-component message="{{ session('status') }}" />
  @endif


  {{ $slot }}
  <script>
    const profileDeleteRoute = "{{ route('profile.delete') }}";
  </script>
  <script src="/js/script.js"></script>
</body>

</html>
