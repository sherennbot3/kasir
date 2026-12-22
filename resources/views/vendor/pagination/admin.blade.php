@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3">
    <p class="mb-0 text-sm text-subtle">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>

    <ul class="m-0 flex list-none flex-wrap items-center gap-1 p-0">
      @if ($paginator->onFirstPage())
        <li><span class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm text-subtle opacity-40" aria-disabled="true" aria-label="Sebelumnya">‹</span></li>
      @else
        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm text-muted no-underline hover:bg-primary-lighter">‹</a></li>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <li><span class="px-2 text-subtle">{{ $element }}</span></li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li><span aria-current="page" class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg bg-primary px-3 text-sm font-semibold text-white">{{ $page }}</span></li>
            @else
              <li><a href="{{ $url }}" class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm text-muted no-underline hover:bg-primary-lighter">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm text-muted no-underline hover:bg-primary-lighter">›</a></li>
      @else
        <li><span class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm text-subtle opacity-40" aria-disabled="true" aria-label="Berikutnya">›</span></li>
      @endif
    </ul>
  </nav>
@endif
