<x-layouts.admin title="Stok Opname">
  <x-ui.page-header title="Stok Opname" subtitle="Hitung stok fisik dan samakan dengan data di sistem.">
    <x-slot:actions>
      <a href="{{ route('admin.stock-opnames.create') }}" class="btn btn-primary">
        <x-icons.plus size="18" /> Opname Baru
      </a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.stock-opnames.index') }}" class="mb-6 grid gap-3 md:grid-cols-[1fr_11rem_11rem_auto]">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nomor opname" aria-label="Cari nomor opname" />
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" aria-label="Dari tanggal" />
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" aria-label="Sampai tanggal" />
        <div class="flex gap-3">
          <button type="submit" class="btn btn-primary">Terapkan</button>
          @if (request()->hasAny(['q', 'from', 'to']))
            <a href="{{ route('admin.stock-opnames.index') }}" class="btn btn-subtle-neutral">Reset</a>
          @endif
        </div>
      </form>

      @if ($opnames->isEmpty())
        <p class="mb-0 py-8 text-center text-subtle">
          @if (request()->hasAny(['q', 'from', 'to']))
            Tidak ada data yang cocok dengan filter.
          @else
            Belum ada opname. Klik "Opname Baru" untuk mulai menghitung stok.
          @endif
        </p>
      @else
        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Nomor</th>
              <th class="py-3 pe-4 text-start font-medium">Tanggal</th>
              <th class="py-3 pe-4 text-end font-medium">Produk dihitung</th>
              <th class="py-3 pe-4 text-end font-medium">Berselisih</th>
              <th class="py-3 pe-4 text-start font-medium">Dicatat oleh</th>
              <th class="py-3"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($opnames as $opname)
              <tr class="border-b border-default last:border-0">
                <td class="py-3 pe-4 font-medium whitespace-nowrap">{{ $opname->reference_no }}</td>
                <td class="py-3 pe-4 whitespace-nowrap">{{ $opname->opname_at->translatedFormat('d M Y, H:i') }}</td>
                <td class="py-3 pe-4 text-end">{{ $opname->items_count }}</td>
                <td class="py-3 pe-4 text-end">
                  @if ($opname->diff_count > 0)
                    <span class="badge badge-warning">{{ $opname->diff_count }} produk</span>
                  @else
                    <span class="text-subtle">Sesuai semua</span>
                  @endif
                </td>
                <td class="py-3 pe-4">{{ $opname->user->name }}</td>
                <td class="py-3 text-end"><x-ui.action :href="route('admin.stock-opnames.show', $opname)">Lihat</x-ui.action></td>
              </tr>
            @endforeach
          </tbody>
        </x-ui.table>

        <div class="mt-6">{{ $opnames->links('vendor.pagination.admin') }}</div>
      @endif
    </div>
  </div>
</x-layouts.admin>
