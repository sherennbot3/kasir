<x-layouts.admin :title="'Opname ' . $opname->reference_no">
  <x-ui.page-header :title="$opname->reference_no" subtitle="Hasil hitung stok fisik.">
    <x-slot:actions>
      <a href="{{ route('admin.stock-opnames.index') }}" class="btn btn-subtle-neutral">Kembali</a>
      <a href="{{ route('admin.stock-opnames.create') }}" class="btn btn-primary">Opname Baru</a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card mb-6">
    <div class="card-body grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <div><p class="mb-1 text-sm text-subtle">Tanggal opname</p><p class="m-0 font-medium text-muted">{{ $opname->opname_at->translatedFormat('d F Y, H:i') }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Dicatat oleh</p><p class="m-0 font-medium text-muted">{{ $opname->user->name }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Produk dihitung</p><p class="m-0 font-medium text-muted">{{ $opname->items->count() }} produk, {{ $diffCount }} berselisih</p></div>
      <div><p class="mb-1 text-sm text-subtle">Catatan</p><p class="m-0 font-medium text-muted">{{ $opname->note ?? '-' }}</p></div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">Produk</th>
            <th class="py-3 pe-4 text-end font-medium">Stok sistem</th>
            <th class="py-3 pe-4 text-end font-medium">Stok fisik</th>
            <th class="py-3 text-end font-medium">Selisih</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($opname->items->sortByDesc(fn ($item) => abs($item->difference)) as $item)
            <tr class="border-b border-default last:border-0">
              <td class="py-3 pe-4 font-medium">{{ $item->product->name }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($item->system_stock) }} {{ $item->product->unit->name }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($item->physical_stock) }} {{ $item->product->unit->name }}</td>
              <td class="py-3 text-end font-medium whitespace-nowrap {{ abs($item->difference) < 0.0005 ? 'text-subtle' : ($item->difference > 0 ? 'text-success' : 'text-danger') }}">
                @if (abs($item->difference) < 0.0005)
                  Sesuai
                @else
                  {{ $item->difference > 0 ? '+' : '' }}{{ \App\Support\Format::qty($item->difference) }}
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </x-ui.table>
    </div>
  </div>
</x-layouts.admin>
