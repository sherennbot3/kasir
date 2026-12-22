@props(['title' => 'Kasir'])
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
  <body class="flex h-dvh flex-col bg-gray-100 text-gray-900">
    <header class="flex h-14 shrink-0 items-center gap-4 border-b border-gray-200 bg-white px-4">
      <a href="{{ route('kasir.index') }}" class="text-lg font-bold text-teal-700 no-underline">{{ config('app.name') }}</a>

      @isset($center)
        <div class="min-w-0 max-w-xl flex-1">{{ $center }}</div>
      @endisset

      <nav class="ms-auto flex items-center gap-1" aria-label="Menu kasir">
        <a href="{{ route('kasir.index') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm text-gray-800 no-underline hover:bg-gray-100 {{ request()->routeIs('kasir.index') ? 'font-semibold' : '' }}">Kasir</a>
        <a href="{{ route('kasir.sales.index') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm text-gray-800 no-underline hover:bg-gray-100 {{ request()->routeIs('kasir.sales.*') ? 'font-semibold' : '' }}">Riwayat</a>
        @if (auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm text-gray-800 no-underline hover:bg-gray-100">Admin</a>
        @endif
      </nav>
      <span class="hidden text-sm text-gray-700 xl:inline">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="min-h-11 rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 hover:bg-gray-50">Keluar</button>
      </form>
    </header>

    <main class="min-h-0 flex-1 overflow-y-auto">
      {{ $slot }}
    </main>

    @stack('scripts')
  </body>
</html>
