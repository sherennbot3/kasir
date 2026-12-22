@props(['title' => null])
<!doctype html>
<html lang="id">
  <head>
    @include('layouts.partials.head', ['title' => $title])
    @stack('head')
  </head>
  <body class="bg-subtle">
    <div class="lg:grid lg:grid-cols-[var(--sidebar-width)_1fr]">
      @include('admin.partials.sidebar')
      <div class="min-w-0 px-4 pt-6 pb-10 sm:px-6 lg:ps-14 lg:pe-12.5 lg:pt-10.5">
        @include('admin.partials.topbar', ['title' => $title])
        <main>
          <x-ui.flash />
          {{ $slot }}
        </main>
      </div>
    </div>
    <x-ui.confirm />
    @stack('scripts')
  </body>
</html>
