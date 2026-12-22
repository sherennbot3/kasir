<x-layouts.admin title="Dashboard">
  <div class="mt-6 mb-8.5 md:mt-8">
    <h2 class="mb-2 text-[1.75rem] leading-tight font-semibold text-muted sm:text-[2rem]">Dashboard</h2>
    <p class="mb-0 text-base text-subtle sm:text-lg">Halo, {{ auth()->user()->name }}. Selamat datang di {{ config('app.name') }} Admin.</p>
  </div>

  @if ($weakAccounts->isNotEmpty())
    <div class="mb-6 rounded-xl bg-danger-lighter px-5 py-4 text-base text-danger-darker" role="alert">
      <p class="m-0 font-semibold">Password bawaan masih dipakai</p>
      <p class="m-0">Akun {{ $weakAccounts->implode(', ') }} masih memakai password dari seeder. Ganti sebelum aplikasi dipakai di toko.
        <a href="{{ route('admin.users.index') }}" class="link link-primary font-medium">Buka daftar pengguna</a></p>
    </div>
  @endif

  {{-- kartu statistik --}}
  <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $stat)
      <div class="card">
        <div class="card-body flex min-h-43 items-center justify-center">
          <div class="flex w-max items-center gap-6.5 xl:flex-col xl:gap-4 xl:text-center">
            <span class="flex size-21 shrink-0 items-center justify-center rounded-full bg-primary-lighter">
              <img src="{{ asset('images/sedap/' . $stat['image']) }}" alt="" width="45" height="45" class="w-11.5" />
            </span>
            <div>
              <p class="mb-0 leading-none font-bold text-muted {{ ! empty($stat['small']) ? 'text-[1.75rem] sm:text-[2rem]' : 'text-[2.375rem] sm:text-[2.875rem]' }}">{{ $stat['value'] }}</p>
              <p class="mt-2.5 mb-0 text-base whitespace-nowrap text-muted sm:text-lg">{{ $stat['label'] }}</p>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- stok perlu perhatian --}}
  <div class="card mt-8">
    <div class="card-body">
      <h3 class="mb-5 text-xl font-semibold text-muted">Stok perlu perhatian</h3>

      @if ($attention->isEmpty())
        <p class="mb-0 text-subtle">Semua stok aman.</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-start text-base text-muted">
            <thead>
              <tr class="border-b border-default text-sm text-subtle">
                <th class="py-3 pe-4 text-start font-medium">Produk</th>
                <th class="py-3 pe-4 text-end font-medium">Stok</th>
                <th class="py-3 pe-4 text-end font-medium">Minimum</th>
                <th class="py-3 text-start font-medium">Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($attention as $product)
                <tr class="border-b border-default last:border-0">
                  <td class="py-3 pe-4">{{ $product->name }}</td>
                  <td class="py-3 pe-4 text-end">{{ \App\Support\Format::qty($product->stock) }} {{ $product->unit->name }}</td>
                  <td class="py-3 pe-4 text-end">{{ \App\Support\Format::qty($product->min_stock) }}</td>
                  <td class="py-3">
                    @if ($product->stock_status === 'out')
                      <span class="badge badge-danger">Habis</span>
                    @else
                      <span class="badge badge-warning">Menipis</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
</x-layouts.admin>
