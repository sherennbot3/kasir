<x-layouts.admin title="Laporan Produk Terjual">
  <x-ui.page-header title="Laporan Produk Terjual" :subtitle="$subtitle">
    <x-slot:actions>
      <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-subtle-neutral"><x-icons.download size="18" /> Ekspor Excel (CSV)</a>
      <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener" class="btn btn-primary">Cetak / PDF</a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card mb-6">
    <div class="card-body">
      @include('admin.reports._period-presets', ['routeName' => 'admin.reports.products'])
      <form method="GET" action="{{ route('admin.reports.products') }}" class="grid gap-3 md:grid-cols-3 xl:grid-cols-5">
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control" aria-label="Dari tanggal" />
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control" aria-label="Sampai tanggal" />
        <select name="category" class="form-select" aria-label="Kategori">
          <option value="">Semua kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
        <select name="sort" class="form-select" aria-label="Urutkan">
          <option value="qty" @selected($report['sort'] === 'qty')>Terlaris (jumlah)</option>
          <option value="revenue" @selected($report['sort'] === 'revenue')>Penjualan terbesar</option>
          <option value="profit" @selected($report['sort'] === 'profit')>Laba terbesar</option>
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
      </form>
    </div>
  </div>

  @include('admin.reports._products', ['report' => $report])
</x-layouts.admin>
