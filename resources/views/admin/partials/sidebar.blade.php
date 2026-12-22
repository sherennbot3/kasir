<aside
  class="offcanvas-lg offcanvas-start w-(--sidebar-width) bg-default lg:sticky lg:top-0 lg:h-dvh"
  tabindex="-1"
  id="sidebar"
  aria-label="Menu utama"
>
  <div class="flex h-full flex-col overflow-y-auto pb-8">
    {{-- brand --}}
    <div class="flex items-start justify-between ps-12.5 pe-6 pt-13">
      <div>
        <a href="{{ route('admin.dashboard') }}" class="inline-block font-brand text-[3.125rem] leading-none font-bold tracking-tight text-default no-underline">
          {{ config('app.name') }}<span class="text-primary">.</span>
        </a>
        <p class="mt-4 mb-0 text-lg text-subtle">Admin Toko</p>
      </div>
      <button type="button" class="btn btn-icon -me-2 text-muted lg:hidden" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu">
        <x-icons.x size="22" />
      </button>
    </div>

    {{-- navigasi --}}
    <nav class="mt-19 ps-12.5 pe-11.5">
      <div class="list-group gap-3">
        @foreach (config('admin_menu') as $item)
          @php
            $enabled = ! empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']);
            $active = $enabled && request()->routeIs(...(array) ($item['active'] ?? $item['route']));
          @endphp

          @if ($enabled)
            <a
              href="{{ route($item['route']) }}"
              class="list-group-item list-group-item-action relative flex h-13.5 items-center gap-6.5 rounded-lg border-0 {{ $active ? 'active font-bold' : '' }}"
              @if ($active) aria-current="page" @endif
            >
              @if ($active)
                <span class="absolute -start-12.5 top-1.5 bottom-1.5 w-1.5 rounded-e-md bg-primary" aria-hidden="true"></span>
              @endif
              <x-dynamic-component :component="'icons.' . $item['icon']" class="shrink-0 stroke-[1.5]" />
              <span>{{ $item['name'] }}</span>
            </a>
          @else
            <span class="list-group-item disabled flex h-13.5 items-center gap-6.5 rounded-lg border-0" aria-disabled="true">
              <x-dynamic-component :component="'icons.' . $item['icon']" class="shrink-0 stroke-[1.5]" />
              <span>{{ $item['name'] }}</span>
            </span>
          @endif
        @endforeach
      </div>
    </nav>

    {{-- atribusi template (lisensi MIT) --}}
    <p class="mt-auto mb-0 ps-12.5 pe-6 pt-10 text-xs text-subtle">Tampilan: Sedap Admin Template (MIT)</p>
  </div>
</aside>
