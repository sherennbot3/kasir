<x-layouts.admin title="Laporan Stok">
  <x-ui.page-header title="Laporan Stok" :subtitle="$subtitle">
    <x-slot:actions>
      <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-subtle-neutral"><x-icons.download size="18" /> Ekspor Excel (CSV)</a>
      <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener" class="btn btn-primary">Cetak / PDF</a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card mb-6">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.reports.stock') }}" class="grid gap-3 md:grid-cols-3">
        <select name="category" class="form-select" aria-label="Kategori">
          <option value="">Semua kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
        <select name="status" class="form-select" aria-label="Status stok">
          <option value="">Semua status</option>
          <option value="low" @selected(request('status') === 'low')>Menipis</option>
          <option value="out" @selected(request('status') === 'out')>Habis</option>
          <option value="active" @selected(request('status') === 'active')>Produk aktif</option>
          <option value="inactive" @selected(request('status') === 'inactive')>Produk nonaktif</option>
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
      </form>
    </div>
  </div>

  @include('admin.reports._stock', ['report' => $report])
</x-layouts.admin>
