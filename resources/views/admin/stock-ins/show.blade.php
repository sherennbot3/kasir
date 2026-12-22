<x-layouts.admin :title="'Stok Masuk ' . $stockIn->reference_no">
  <x-ui.page-header :title="$stockIn->reference_no" subtitle="Detail penerimaan barang.">
    <x-slot:actions>
      <a href="{{ route('admin.stock-ins.index') }}" class="btn btn-subtle-neutral">Kembali</a>
      <a href="{{ route('admin.stock-ins.create') }}" class="btn btn-primary">Stok Masuk Baru</a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card mb-6">
    <div class="card-body grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <div><p class="mb-1 text-sm text-subtle">Tanggal terima</p><p class="m-0 font-medium text-muted">{{ $stockIn->received_at->translatedFormat('d F Y, H:i') }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Pemasok</p><p class="m-0 font-medium text-muted">{{ $stockIn->supplier_name ?? '-' }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Dicatat oleh</p><p class="m-0 font-medium text-muted">{{ $stockIn->user->name }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Catatan</p><p class="m-0 font-medium text-muted">{{ $stockIn->note ?? '-' }}</p></div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">Produk</th>
            <th class="py-3 pe-4 text-end font-medium">Jumlah</th>
            <th class="py-3 pe-4 text-end font-medium">Harga beli</th>
            <th class="py-3 text-end font-medium">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($stockIn->items as $item)
            <tr class="border-b border-default last:border-0">
              <td class="py-3 pe-4 font-medium">{{ $item->product->name }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($item->qty) }} {{ $item->product->unit->name }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($item->cost_price) }}</td>
              <td class="py-3 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($item->subtotal) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="border-t border-default text-lg font-bold">
            <td colspan="3" class="py-4 pe-4 text-end">Total</td>
            <td class="py-4 text-end whitespace-nowrap text-primary">{{ \App\Support\Format::rupiah($total) }}</td>
          </tr>
        </tfoot>
      </x-ui.table>
    </div>
  </div>
</x-layouts.admin>
