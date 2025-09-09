@php
  /** @var $paginator \Illuminate\Pagination\LengthAwarePaginator */
@endphp

@if ($paginator->hasPages())
  <div class="pagination">
    {{-- First Page Link --}}
    @if (!$paginator->onFirstPage())
      <a href="{{ $paginator->appends(request()->query())->url(1) }}">
        <div class="pagination-btn">
          << </div>
      </a>
      <a href="{{ $paginator->previousPageUrl() }}">
        <div class="pagination-btn">
          < </div>
      </a>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
      {{-- "Three Dots" Separator --}}
      @if (is_string($element))
        <div class="pagination-btn active">{{ $element }}</div>
      @endif

      {{-- Array Of Links --}}
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <div class="pagination-btn active">{{ $page }}</div>
          @else
            <a href="{{ $url }}">
              <div class="pagination-btn">{{ $page }}</div>
            </a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Page Link & Last Page Link --}}
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}">
        <div class="pagination-btn"> > </div>
      </a>
      <a href="{{ $paginator->appends(request()->query())->url($paginator->lastPage()) }}">
        <div class="pagination-btn"> >> </div>
      </a>
    @endif
  </div>
@endif
