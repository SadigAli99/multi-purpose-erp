@php
    // paginator mütləq paginator olmalıdır
    $current = $paginator->currentPage();
    $last    = $paginator->lastPage();

    // neçə səhifə linki görünsün (istəyə görə artır)
    $window = 2;

    $start = max(1, $current - $window);
    $end   = min($last, $current + $window);
@endphp

@if ($paginator->hasPages())
    <div class="pagination">
        {{-- Prev --}}
        @if ($paginator->onFirstPage())
            <button class="pagination-btn" disabled>
                <i data-lucide="chevron-left"></i>
            </button>
        @else
            <a class="pagination-btn"
               href="{{ $paginator->previousPageUrl() }}"
               onclick="event.preventDefault(); filter({{ $current - 1 }})"
               rel="prev">
                <i data-lucide="chevron-left"></i>
            </a>
        @endif

        {{-- First + ... --}}
        @if ($start > 1)
            <a class="pagination-btn"
               href="{{ $paginator->url(1) }}"
               onclick="event.preventDefault(); filter(1)">1</a>

            @if ($start > 2)
                <button class="pagination-btn" disabled>...</button>
            @endif
        @endif

        {{-- Page numbers --}}
        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $current)
                <button class="pagination-btn active">{{ $page }}</button>
            @else
                <a class="pagination-btn"
                   href="{{ $paginator->url($page) }}"
                   onclick="event.preventDefault(); filter({{ $page }})">
                    {{ $page }}
                </a>
            @endif
        @endfor

        {{-- ... + Last --}}
        @if ($end < $last)
            @if ($end < $last - 1)
                <button class="pagination-btn" disabled>...</button>
            @endif

            <a class="pagination-btn"
               href="{{ $paginator->url($last) }}"
               onclick="event.preventDefault(); filter({{ $last }})">
                {{ $last }}
            </a>
        @endif

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a class="pagination-btn"
               href="{{ $paginator->nextPageUrl() }}"
               onclick="event.preventDefault(); filter({{ $current + 1 }})"
               rel="next">
                <i data-lucide="chevron-right"></i>
            </a>
        @else
            <button class="pagination-btn" disabled>
                <i data-lucide="chevron-right"></i>
            </button>
        @endif
    </div>
@endif
