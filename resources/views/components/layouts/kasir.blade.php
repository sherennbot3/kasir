@props(['title' => 'Kasir'])
@php
  $links = [
    ['Kasir', route('kasir.index'), request()->routeIs('kasir.index')],
    ['Riwayat', route('kasir.sales.index'), request()->routeIs('kasir.sales.*')],
    ['Profil', route('profile.edit'), request()->routeIs('profile.*')],
  ];
  if (auth()->user()->isAdmin()) {
    $links[] = ['Admin', route('admin.dashboard'), false];
  }
@endphp
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title }} – {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="flex h-dvh touch-manipulation flex-col bg-gray-100 text-gray-900">
    <header class="relative z-20 flex h-14 shrink-0 items-center gap-3 border-b border-gray-200 bg-white px-3 md:gap-4 md:px-4">
      <a href="{{ route('kasir.index') }}" class="shrink-0 text-lg font-bold text-teal-700 no-underline">{{ config('app.name') }}</a>

      @isset($center)
        <div class="min-w-0 max-w-xl flex-1">{{ $center }}</div>
      @endisset

      {{-- layar lebar: tautan langsung --}}
      <nav class="ms-auto hidden items-center gap-1 lg:flex" aria-label="Menu kasir">
        @foreach ($links as [$label, $url, $active])
          <a href="{{ $url }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm text-gray-800 no-underline hover:bg-gray-100 {{ $active ? 'font-semibold' : '' }}">{{ $label }}</a>
        @endforeach
      </nav>
      <span class="hidden text-sm text-gray-700 xl:inline">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
        @csrf
        <button type="submit" class="min-h-11 rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 hover:bg-gray-50">Keluar</button>
      </form>

      {{-- tablet dan HP: menu lipat --}}
      <details data-menu class="relative ms-auto shrink-0 lg:hidden">
        <summary class="flex min-h-11 cursor-pointer list-none items-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-800 [&::-webkit-details-marker]:hidden">Menu</summary>
        <div class="absolute end-0 top-full mt-2 w-56 rounded-xl border border-gray-200 bg-white p-2 shadow-lg">
          <p class="m-0 px-3 py-2 text-xs text-gray-700">{{ auth()->user()->name }}</p>
          @foreach ($links as [$label, $url, $active])
            <a href="{{ $url }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm text-gray-800 no-underline hover:bg-gray-100 {{ $active ? 'font-semibold' : '' }}">{{ $label }}</a>
          @endforeach
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex min-h-11 w-full items-center rounded-lg px-3 text-start text-sm text-red-700 hover:bg-red-50">Keluar</button>
          </form>
        </div>
      </details>
    </header>

    <main class="min-h-0 flex-1 overflow-y-auto">
      {{ $slot }}
    </main>

    <script>
      // Tutup menu lipat saat mengetuk di luarnya
      document.addEventListener('click', (e) => {
        document.querySelectorAll('details[data-menu][open]').forEach((d) => { if (!d.contains(e.target)) d.open = false; });
      });
    </script>
    @stack('scripts')
  </body>
</html>
