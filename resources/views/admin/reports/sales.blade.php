<x-layouts.admin title="Laporan Penjualan & Laba">
  <x-ui.page-header title="Laporan Penjualan & Laba" :subtitle="$subtitle">
    <x-slot:actions>
      <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-subtle-neutral"><x-icons.download size="18" /> Ekspor Excel (CSV)</a>
      <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener" class="btn btn-primary">Cetak / PDF</a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card mb-6">
    <div class="card-body">
      @include('admin.reports._period-presets', ['routeName' => 'admin.reports.sales'])
      <form method="GET" action="{{ route('admin.reports.sales') }}" class="grid gap-3 md:grid-cols-3 xl:grid-cols-6">
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control" aria-label="Dari tanggal" />
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control" aria-label="Sampai tanggal" />
        <select name="group" class="form-select" aria-label="Kelompokkan">
          <option value="day" @selected($report['group'] === 'day')>Per hari</option>
          <option value="month" @selected($report['group'] === 'month')>Per bulan</option>
        </select>
        <select name="cashier" class="form-select" aria-label="Kasir">
          <option value="">Semua kasir</option>
          @foreach ($cashiers as $cashier)
            <option value="{{ $cashier->id }}" @selected(request('cashier') == $cashier->id)>{{ $cashier->name }}</option>
          @endforeach
        </select>
        <select name="method" class="form-select" aria-label="Metode bayar">
          <option value="">Semua metode</option>
          @foreach (\App\Models\Sale::PAYMENT_METHODS as $value => $label)
            <option value="{{ $value }}" @selected(request('method') === $value)>{{ $label }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Terapkan</button>
      </form>
    </div>
  </div>

  @include('admin.reports._sales', ['report' => $report])
</x-layouts.admin>
