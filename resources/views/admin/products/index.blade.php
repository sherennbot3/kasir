@php
  $statusOptions = ['' => 'Semua status', 'active' => 'Aktif', 'inactive' => 'Nonaktif', 'low' => 'Stok menipis', 'out' => 'Stok habis'];
@endphp
<x-layouts.admin title="Produk & Stok">
  <x-ui.page-header title="Produk & Stok" subtitle="Kelola produk, harga, dan stok.">
    <x-slot:actions>
      <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <x-icons.plus size="18" /> Tambah Produk
      </a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card">
    <div class="card-body">
      {{-- pencarian dan filter --}}
      <form method="GET" action="{{ route('admin.products.index') }}" class="mb-6 grid gap-3 md:grid-cols-[1fr_12rem_12rem_auto]">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau barcode" aria-label="Cari produk" />
        <select name="category" class="form-select" aria-label="Kategori">
          <option value="">Semua kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
        <select name="status" class="form-select" aria-label="Status">
          @foreach ($statusOptions as $value => $label)
            <option value="{{ $value }}" @selected(request('status', '') === (string) $value)>{{ $label }}</option>
          @endforeach
        </select>
        <div class="flex gap-3">
          <button type="submit" class="btn btn-primary">Terapkan</button>
          @if (request()->hasAny(['q', 'category', 'status']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-subtle-neutral">Reset</a>
          @endif
        </div>
      </form>

      @if ($products->isEmpty())
        <p class="mb-0 py-8 text-center text-subtle">
          @if (request()->hasAny(['q', 'category', 'status']))
            Tidak ada produk yang cocok dengan pencarian.
          @else
            Belum ada produk. Klik "Tambah Produk" untuk memulai.
          @endif
        </p>
      @else
        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Gambar</th>
              <th class="py-3 pe-4 text-start font-medium">Produk</th>
              <th class="py-3 pe-4 text-start font-medium">Kategori</th>
              <th class="py-3 pe-4 text-end font-medium">Harga jual</th>
              <th class="py-3 pe-4 text-end font-medium">Stok</th>
              <th class="py-3 pe-4 text-start font-medium">Status</th>
              <th class="py-3"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($products as $product)
              <tr class="border-b border-default last:border-0">
                <td class="py-3 pe-4">
                  <img src="{{ $product->image_url }}" alt="" width="44" height="44" loading="lazy" class="size-11 rounded-lg bg-secondary-lighter object-cover" />
                </td>
                <td class="py-3 pe-4">
                  <span class="block font-medium">{{ $product->name }}</span>
                  <span class="block text-xs text-subtle">{{ $product->barcode ?? 'Tanpa barcode' }}</span>
                </td>
                <td class="py-3 pe-4">{{ $product->category->name }}</td>
                <td class="py-3 pe-4 text-end whitespace-nowrap">
                  {{ \App\Support\Format::rupiah($product->selling_price) }}
                  <span class="block text-xs text-subtle">Beli {{ \App\Support\Format::rupiah($product->cost_price) }}</span>
                </td>
                <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($product->stock) }} {{ $product->unit->name }}</td>
                <td class="py-3 pe-4">
                  <div class="flex flex-wrap gap-1">
                    @if ($product->stock_status === 'out')
                      <span class="badge badge-danger">Habis</span>
                    @elseif ($product->stock_status === 'low')
                      <span class="badge badge-warning">Menipis</span>
                    @endif
                    @unless ($product->is_active)
                      <span class="badge badge-secondary">Nonaktif</span>
                    @endunless
                  </div>
                </td>
                <td class="py-3 text-end whitespace-nowrap">
                  <x-ui.action :href="route('admin.products.stock-card', $product)">Kartu stok</x-ui.action>
                  <x-ui.action :href="route('admin.products.edit', $product)">Ubah</x-ui.action>
                  <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline"
                        data-confirm="Hapus produk &quot;{{ $product->name }}&quot;? Riwayat transaksinya tetap tersimpan.">
                    @csrf
                    @method('DELETE')
                    <x-ui.action variant="danger" type="submit">Hapus</x-ui.action>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </x-ui.table>

        <div class="mt-6">
          {{ $products->links('vendor.pagination.admin') }}
        </div>
      @endif
    </div>
  </div>
</x-layouts.admin>
