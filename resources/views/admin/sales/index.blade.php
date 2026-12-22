<x-layouts.admin title="Penjualan">
  <x-ui.page-header title="Penjualan" subtitle="Riwayat transaksi kasir. Ringkasan tidak menghitung transaksi yang dibatalkan." />

  <div class="mb-6 grid gap-6 sm:grid-cols-3">
    <div class="card"><div class="card-body">
      <p class="mb-1 text-sm text-subtle">Transaksi selesai</p>
      <p class="m-0 text-[2rem] leading-tight font-bold text-muted">{{ \App\Support\Format::qty($summary['count']) }}</p>
    </div></div>
    <div class="card"><div class="card-body">
      <p class="mb-1 text-sm text-subtle">Total penjualan</p>
      <p class="m-0 text-[2rem] leading-tight font-bold text-primary">{{ \App\Support\Format::rupiah($summary['total']) }}</p>
    </div></div>
    <div class="card"><div class="card-body">
      <p class="mb-1 text-sm text-subtle">Laba kotor (perkiraan)</p>
      <p class="m-0 text-[2rem] leading-tight font-bold text-muted">{{ \App\Support\Format::rupiah($summary['profit']) }}</p>
    </div></div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.sales.index') }}" class="mb-6 grid gap-3 md:grid-cols-3 xl:grid-cols-6">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nomor invoice" aria-label="Nomor invoice" />
        <select name="status" class="form-select" aria-label="Status">
          <option value="">Semua status</option>
          <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
          <option value="void" @selected(request('status') === 'void')>Dibatalkan</option>
        </select>
        <select name="method" class="form-select" aria-label="Metode bayar">
          <option value="">Semua metode</option>
          @foreach (\App\Models\Sale::PAYMENT_METHODS as $value => $label)
            <option value="{{ $value }}" @selected(request('method') === $value)>{{ $label }}</option>
          @endforeach
        </select>
        <select name="cashier" class="form-select" aria-label="Kasir">
          <option value="">Semua kasir</option>
          @foreach ($cashiers as $cashier)
            <option value="{{ $cashier->id }}" @selected(request('cashier') == $cashier->id)>{{ $cashier->name }}</option>
          @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" aria-label="Dari tanggal" />
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" aria-label="Sampai tanggal" />
        <div class="flex gap-3 md:col-span-3 xl:col-span-6">
          <button type="submit" class="btn btn-primary">Terapkan</button>
          @if (request()->hasAny(['q', 'status', 'method', 'cashier', 'from', 'to']))
            <a href="{{ route('admin.sales.index') }}" class="btn btn-subtle-neutral">Reset</a>
          @endif
        </div>
      </form>

      @if ($sales->isEmpty())
        <p class="mb-0 py-8 text-center text-subtle">
          @if (request()->hasAny(['q', 'status', 'method', 'cashier', 'from', 'to']))
            Tidak ada transaksi yang cocok dengan filter.
          @else
            Belum ada transaksi. Penjualan dari halaman kasir akan muncul di sini.
          @endif
        </p>
      @else
        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Nomor</th>
              <th class="py-3 pe-4 text-start font-medium">Waktu</th>
              <th class="py-3 pe-4 text-start font-medium">Kasir</th>
              <th class="py-3 pe-4 text-end font-medium">Item</th>
              <th class="py-3 pe-4 text-start font-medium">Bayar</th>
              <th class="py-3 pe-4 text-end font-medium">Total</th>
              <th class="py-3 pe-4 text-start font-medium">Status</th>
              <th class="py-3"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($sales as $sale)
              <tr class="border-b border-default last:border-0">
                <td class="py-3 pe-4 font-medium whitespace-nowrap">{{ $sale->invoice_no }}</td>
                <td class="py-3 pe-4 whitespace-nowrap">{{ $sale->created_at->translatedFormat('d M Y, H:i') }}</td>
                <td class="py-3 pe-4">{{ $sale->cashier->name }}</td>
                <td class="py-3 pe-4 text-end">{{ $sale->items_count }}</td>
                <td class="py-3 pe-4">{{ \App\Models\Sale::PAYMENT_METHODS[$sale->payment_method] ?? $sale->payment_method }}</td>
                <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($sale->total) }}</td>
                <td class="py-3 pe-4">
                  @if ($sale->isVoid())
                    <span class="badge badge-danger">Dibatalkan</span>
                  @else
                    <span class="badge badge-primary">Selesai</span>
                  @endif
                </td>
                <td class="py-3 text-end"><x-ui.action :href="route('admin.sales.show', $sale)">Detail</x-ui.action></td>
              </tr>
            @endforeach
          </tbody>
        </x-ui.table>

        <div class="mt-6">{{ $sales->links('vendor.pagination.admin') }}</div>
      @endif
    </div>
  </div>
</x-layouts.admin>
