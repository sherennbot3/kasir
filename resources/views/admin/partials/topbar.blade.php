@php
  $user = auth()->user();
  $initial = strtoupper(mb_substr($user->name, 0, 1));
@endphp
<div class="sticky top-0 z-20 -mx-4 -mt-6 bg-default px-4 py-3 shadow-(--shadow-card) sm:-mx-6 sm:px-6 md:static md:mx-0 md:mt-0 md:bg-transparent md:p-0 md:shadow-none">
  <header class="flex items-center gap-3 lg:gap-12">
    <button type="button" class="btn btn-icon -ms-2 text-muted lg:hidden" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
      <x-icons.menu size="24" />
    </button>
    <a href="{{ route('admin.dashboard') }}" class="font-brand text-2xl leading-none font-bold tracking-tight text-default no-underline md:hidden">
      {{ config('app.name') }}<span class="text-primary">.</span>
    </a>
    <h1 class="sr-only">{{ $title }}</h1>

    <div class="ms-auto flex shrink-0 items-center gap-3 sm:gap-4">
      <div class="dropdown">
        <button type="button" class="flex items-center gap-5 text-start" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="hidden text-base whitespace-nowrap text-muted xl:inline">Halo, <b class="font-semibold">{{ $user->name }}</b></span>
          <span class="flex size-10 items-center justify-center rounded-full bg-primary-lighter font-bold text-primary sm:size-14" aria-hidden="true">{{ $initial }}</span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <span class="dropdown-item-text text-sm text-subtle">{{ $user->email }}</span>
          <hr class="dropdown-divider" />
          <a class="dropdown-item" href="{{ route('profile.edit') }}">Profil &amp; password</a>
          <a class="dropdown-item" href="{{ route('kasir.index') }}">Buka halaman kasir</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item w-full text-start">Keluar</button>
          </form>
        </div>
      </div>
    </div>
  </header>
</div>
