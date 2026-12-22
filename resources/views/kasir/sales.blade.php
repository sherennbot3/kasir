<x-layouts.kasir title="Riwayat Hari Ini">
  <div class="mx-auto max-w-5xl p-5">
    <h1 class="mb-1 text-2xl font-semibold text-gray-900">Riwayat hari ini</h1>
    <p class="mb-6 text-sm text-gray-700">{{ now()->translatedFormat('l, d F Y') }}{{ auth()->user()->isAdmin() ? ' · semua kasir' : '' }}</p>

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
      <div class="rounded-xl border border-gray-200 bg-white p-5">
        <p class="mb-1 text-sm text-gray-700">Jumlah transaksi</p>
        <p class="m-0 text-3xl font-bold text-gray-900">{{ $summary['count'] }}</p>
      </div>
      <div class="rounded-xl border border-gray-200 bg-white p-5">
        <p class="mb-1 text-sm text-gray-700">Total penjualan</p>
        <p class="m-0 text-3xl font-bold text-teal-700">{{ \App\Support\Format::rupiah($summary['total']) }}</p>
      </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5">
      @if ($sales->isEmpty())
        <p class="m-0 py-8 text-center text-gray-700">Belum ada transaksi hari ini.</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-start text-sm text-gray-900">
            <thead>
              <tr class="border-b border-gray-200 text-gray-700">
                <th class="py-3 pe-4 text-start font-medium">Nomor</th>
                <th class="py-3 pe-4 text-start font-medium">Jam</th>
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
                <tr class="border-b border-gray-200 last:border-0">
                  <td class="py-3 pe-4 font-medium whitespace-nowrap">{{ $sale->invoice_no }}</td>
                  <td class="py-3 pe-4 whitespace-nowrap">{{ $sale->created_at->format('H:i') }}</td>
                  <td class="py-3 pe-4">{{ $sale->cashier->name }}</td>
                  <td class="py-3 pe-4 text-end">{{ $sale->items_count }}</td>
                  <td class="py-3 pe-4">{{ \App\Models\Sale::PAYMENT_METHODS[$sale->payment_method] ?? $sale->payment_method }}</td>
                  <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($sale->total) }}</td>
                  <td class="py-3 pe-4">
                    @if ($sale->isVoid())
                      <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">Dibatalkan</span>
                    @else
                      <span class="rounded-full bg-teal-100 px-2.5 py-1 text-xs font-semibold text-teal-800">Selesai</span>
                    @endif
                  </td>
                  <td class="py-3 text-end">
                    <a href="{{ route('kasir.sales.receipt', $sale) }}" target="_blank" rel="noopener"
                       class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium text-teal-800 no-underline hover:bg-teal-50">Struk</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="mt-5">{{ $sales->links('vendor.pagination.admin') }}</div>
      @endif
    </div>
  </div>
</x-layouts.kasir>
