<x-layouts.admin :title="'Transaksi ' . $sale->invoice_no">
  <x-ui.page-header :title="$sale->invoice_no" subtitle="Detail transaksi penjualan.">
    <x-slot:actions>
      <a href="{{ route('admin.sales.index') }}" class="btn btn-subtle-neutral">Kembali</a>
      <a href="{{ route('kasir.sales.receipt', $sale) }}" target="_blank" rel="noopener" class="btn btn-subtle-neutral">Lihat struk</a>
      @unless ($sale->isVoid())
        <button type="button" class="btn btn-subtle-danger" onclick="document.getElementById('void-dialog').showModal()">Batalkan transaksi</button>
      @endunless
    </x-slot:actions>
  </x-ui.page-header>

  @if ($sale->isVoid())
    <div class="mb-6 rounded-xl bg-danger-lighter px-5 py-4 text-base text-danger-darker" role="status">
      <p class="m-0 font-semibold">Transaksi ini dibatalkan</p>
      <p class="m-0">
        Oleh {{ $sale->voidedBy?->name ?? '-' }}
        @if ($sale->voided_at) pada {{ $sale->voided_at->translatedFormat('d F Y, H:i') }} @endif
        · Alasan: {{ $sale->void_reason }}
      </p>
    </div>
  @endif

  <div class="card mb-6">
    <div class="card-body grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <div><p class="mb-1 text-sm text-subtle">Waktu</p><p class="m-0 font-medium text-muted">{{ $sale->created_at->translatedFormat('d F Y, H:i') }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Kasir</p><p class="m-0 font-medium text-muted">{{ $sale->cashier->name }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Metode bayar</p><p class="m-0 font-medium text-muted">{{ \App\Models\Sale::PAYMENT_METHODS[$sale->payment_method] ?? $sale->payment_method }}</p></div>
      <div><p class="mb-1 text-sm text-subtle">Status</p>
        <p class="m-0">
          @if ($sale->isVoid()) <span class="badge badge-danger">Dibatalkan</span> @else <span class="badge badge-primary">Selesai</span> @endif
        </p>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">Produk</th>
            <th class="py-3 pe-4 text-end font-medium">Jumlah</th>
            <th class="py-3 pe-4 text-end font-medium">Harga</th>
            <th class="py-3 text-end font-medium">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($sale->items as $item)
            <tr class="border-b border-default last:border-0">
              <td class="py-3 pe-4 font-medium">{{ $item->product_name }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($item->qty) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($item->price) }}</td>
              <td class="py-3 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($item->subtotal) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="text-base">
          <tr class="border-t border-default"><td colspan="3" class="py-2 pe-4 text-end text-subtle">Subtotal</td><td class="py-2 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($sale->subtotal) }}</td></tr>
          @if ($sale->discount > 0)
            <tr><td colspan="3" class="py-2 pe-4 text-end text-subtle">Diskon</td><td class="py-2 text-end whitespace-nowrap">-{{ \App\Support\Format::rupiah($sale->discount) }}</td></tr>
          @endif
          <tr class="text-lg font-bold"><td colspan="3" class="py-2 pe-4 text-end">Total</td><td class="py-2 text-end whitespace-nowrap text-primary">{{ \App\Support\Format::rupiah($sale->total) }}</td></tr>
          <tr><td colspan="3" class="py-2 pe-4 text-end text-subtle">Dibayar</td><td class="py-2 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($sale->paid_amount) }}</td></tr>
          <tr><td colspan="3" class="py-2 pe-4 text-end text-subtle">Kembalian</td><td class="py-2 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($sale->change_amount) }}</td></tr>
        </tfoot>
      </x-ui.table>
    </div>
  </div>

  @unless ($sale->isVoid())
    <dialog id="void-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-default p-0 text-muted shadow-xl backdrop:bg-black/40">
      <form method="POST" action="{{ route('admin.sales.void', $sale) }}" class="p-6">
        @csrf
        <h2 class="mb-2 text-xl font-semibold text-muted">Batalkan transaksi?</h2>
        <p class="mb-4 text-base text-subtle">Stok semua barang di transaksi ini akan dikembalikan. Tindakan ini tidak bisa diulang.</p>
        <label for="reason" class="form-label text-muted">Alasan pembatalan</label>
        <textarea id="reason" name="reason" rows="3" maxlength="255" required class="form-control mb-6" placeholder="Contoh: salah input, pelanggan batal"></textarea>
        <div class="flex justify-end gap-3">
          <button type="button" class="btn btn-subtle-neutral" data-close-dialog>Kembali</button>
          <button type="submit" class="btn btn-subtle-danger">Ya, batalkan</button>
        </div>
      </form>
    </dialog>
  @endunless
</x-layouts.admin>
