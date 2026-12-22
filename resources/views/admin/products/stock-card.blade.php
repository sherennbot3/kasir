@php
  $typeBadge = [
    'stock_in' => 'badge-primary',
    'sale'     => 'badge-info',
    'void'     => 'badge-warning',
    'opname'   => 'badge-secondary',
  ];
@endphp
<x-layouts.admin :title="'Kartu Stok ' . $product->name">
  <x-ui.page-header title="Kartu Stok" :subtitle="$product->name">
    <x-slot:actions>
      <a href="{{ route('admin.products.index') }}" class="btn btn-subtle-neutral">Kembali</a>
      <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-subtle-neutral">Ubah produk</a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card mb-6">
    <div class="card-body grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <div><p class="mb-1 text-sm text-subtle">Stok saat ini</p><p class="m-0 text-2xl font-bold text-primary">{{ \App\Support\Format::qty($product->stock) }} {{ $product->unit->name }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Stok minimum</p><p class="m-0 font-medium text-muted">{{ \App\Support\Format::qty($product->min_stock) }} {{ $product->unit->name }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Kategori</p><p class="m-0 font-medium text-muted">{{ $product->category->name }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Barcode</p><p class="m-0 font-medium text-muted">{{ $product->barcode ?? '-' }}</p></div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.products.stock-card', $product) }}" class="mb-6 grid gap-3 md:grid-cols-[12rem_11rem_11rem_auto]">
        <select name="type" class="form-select" aria-label="Jenis">
          <option value="">Semua jenis</option>
          @foreach (\App\Models\StockMovement::TYPES as $value => $label)
            <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
          @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" aria-label="Dari tanggal" />
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" aria-label="Sampai tanggal" />
        <div class="flex gap-3">
          <button type="submit" class="btn btn-primary">Terapkan</button>
          @if (request()->hasAny(['type', 'from', 'to']))
            <a href="{{ route('admin.products.stock-card', $product) }}" class="btn btn-subtle-neutral">Reset</a>
          @endif
        </div>
      </form>

      @if ($movements->isEmpty())
        <p class="mb-0 py-8 text-center text-subtle">Belum ada pergerakan stok untuk produk ini.</p>
      @else
        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Waktu</th>
              <th class="py-3 pe-4 text-start font-medium">Jenis</th>
              <th class="py-3 pe-4 text-start font-medium">Referensi</th>
              <th class="py-3 pe-4 text-end font-medium">Perubahan</th>
              <th class="py-3 pe-4 text-end font-medium">Stok akhir</th>
              <th class="py-3 text-start font-medium">Oleh</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($movements as $movement)
              @php
                $ref = $movement->reference;
                $refLabel = match (true) {
                  $ref instanceof \App\Models\Sale => $ref->invoice_no,
                  $ref instanceof \App\Models\StockIn, $ref instanceof \App\Models\StockOpname => $ref->reference_no,
                  default => null,
                };
                $refUrl = match (true) {
                  $ref instanceof \App\Models\Sale => route('admin.sales.show', $ref),
                  $ref instanceof \App\Models\StockIn => route('admin.stock-ins.show', $ref),
                  $ref instanceof \App\Models\StockOpname => route('admin.stock-opnames.show', $ref),
                  default => null,
                };
              @endphp
              <tr class="border-b border-default last:border-0">
                <td class="py-3 pe-4 whitespace-nowrap">{{ $movement->created_at->translatedFormat('d M Y, H:i') }}</td>
                <td class="py-3 pe-4"><span class="badge {{ $typeBadge[$movement->type] ?? 'badge-secondary' }}">{{ \App\Models\StockMovement::TYPES[$movement->type] ?? $movement->type }}</span></td>
                <td class="py-3 pe-4">
                  @if ($refUrl)
                    <a href="{{ $refUrl }}" class="link link-primary font-medium">{{ $refLabel }}</a>
                  @else
                    <span class="text-subtle">{{ $movement->note ?? '-' }}</span>
                  @endif
                </td>
                <td class="py-3 pe-4 text-end font-semibold whitespace-nowrap {{ $movement->qty_change > 0 ? 'text-success' : 'text-danger' }}">
                  {{ $movement->qty_change > 0 ? '+' : '' }}{{ \App\Support\Format::qty($movement->qty_change) }}
                </td>
                <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($movement->stock_after) }}</td>
                <td class="py-3">{{ $movement->user?->name ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </x-ui.table>

        <div class="mt-6">{{ $movements->links('vendor.pagination.admin') }}</div>
      @endif
    </div>
  </div>
</x-layouts.admin>
