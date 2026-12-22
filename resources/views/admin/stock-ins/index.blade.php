<x-layouts.admin title="Stok Masuk">
  <x-ui.page-header title="Stok Masuk" subtitle="Riwayat barang yang diterima dari pemasok.">
    <x-slot:actions>
      <a href="{{ route('admin.stock-ins.create') }}" class="btn btn-primary">
        <x-icons.plus size="18" /> Stok Masuk Baru
      </a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.stock-ins.index') }}" class="mb-6 grid gap-3 md:grid-cols-[1fr_11rem_11rem_auto]">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nomor atau pemasok" aria-label="Cari nomor atau pemasok" />
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" aria-label="Dari tanggal" />
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" aria-label="Sampai tanggal" />
        <div class="flex gap-3">
          <button type="submit" class="btn btn-primary">Terapkan</button>
          @if (request()->hasAny(['q', 'from', 'to']))
            <a href="{{ route('admin.stock-ins.index') }}" class="btn btn-subtle-neutral">Reset</a>
          @endif
        </div>
      </form>

      @if ($stockIns->isEmpty())
        <p class="mb-0 py-8 text-center text-subtle">
          @if (request()->hasAny(['q', 'from', 'to']))
            Tidak ada data yang cocok dengan filter.
          @else
            Belum ada stok masuk. Klik "Stok Masuk Baru" untuk mencatat penerimaan barang.
          @endif
        </p>
      @else
        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Nomor</th>
              <th class="py-3 pe-4 text-start font-medium">Tanggal terima</th>
              <th class="py-3 pe-4 text-start font-medium">Pemasok</th>
              <th class="py-3 pe-4 text-end font-medium">Item</th>
              <th class="py-3 pe-4 text-end font-medium">Total</th>
              <th class="py-3 pe-4 text-start font-medium">Dicatat oleh</th>
              <th class="py-3"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($stockIns as $stockIn)
              <tr class="border-b border-default last:border-0">
                <td class="py-3 pe-4 font-medium whitespace-nowrap">{{ $stockIn->reference_no }}</td>
                <td class="py-3 pe-4 whitespace-nowrap">{{ $stockIn->received_at->translatedFormat('d M Y, H:i') }}</td>
                <td class="py-3 pe-4">{{ $stockIn->supplier_name ?? '-' }}</td>
                <td class="py-3 pe-4 text-end">{{ $stockIn->items_count }}</td>
                <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($stockIn->total_amount) }}</td>
                <td class="py-3 pe-4">{{ $stockIn->user->name }}</td>
                <td class="py-3 text-end"><x-ui.action :href="route('admin.stock-ins.show', $stockIn)">Lihat</x-ui.action></td>
              </tr>
            @endforeach
          </tbody>
        </x-ui.table>

        <div class="mt-6">{{ $stockIns->links('vendor.pagination.admin') }}</div>
      @endif
    </div>
  </div>
</x-layouts.admin>
