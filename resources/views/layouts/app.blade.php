@props(['title'])

<x-base :$title>
  <x-nav-component />

  {{ $slot }}
</x-base>
