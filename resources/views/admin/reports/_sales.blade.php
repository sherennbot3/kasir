@php
  $s = $report['summary'];
  $rp = fn ($v) => \App\Support\Format::rupiah($v);
  $cards = [
    ['Transaksi selesai', \App\Support\Format::qty($s['transactions']), ''],
    ['Penjualan kotor', $rp($s['gross']), ''],
    ['Diskon', $rp($s['discount']), ''],
    ['Penjualan bersih', $rp($s['net']), 'text-primary'],
    ['HPP (harga beli)', $rp($s['cost']), ''],
    ['Laba kotor · margin ' . number_format($s['margin'], 1, ',', '.') . '%', $rp($s['profit']), $s['profit'] >= 0 ? 'text-success' : 'text-danger'],
  ];
@endphp

<div class="mb-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
  @foreach ($cards as [$label, $value, $tone])
    <div class="card">
      <div class="card-body">
        <p class="mb-1 text-sm text-subtle">{{ $label }}</p>
        <p class="m-0 text-[1.75rem] leading-tight font-bold {{ $tone ?: 'text-muted' }}">{{ $value }}</p>
      </div>
    </div>
  @endforeach
</div>

@if ($report['void']['count'] > 0)
  <p class="mb-6 rounded-xl bg-warning-lighter px-5 py-3 text-sm text-warning-darker">
    Tidak termasuk {{ $report['void']['count'] }} transaksi dibatalkan senilai {{ $rp($report['void']['total']) }}.
  </p>
@endif

<div class="card mb-6">
  <div class="card-body">
    <h3 class="mb-5 text-xl font-semibold text-muted">Per {{ $report['group'] === 'month' ? 'bulan' : 'hari' }}</h3>
    @if (empty($report['rows']))
      <p class="mb-0 py-6 text-center text-subtle">Tidak ada transaksi pada periode ini.</p>
    @else
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">{{ $report['group'] === 'month' ? 'Bulan' : 'Tanggal' }}</th>
            <th class="py-3 pe-4 text-end font-medium">Transaksi</th>
            <th class="py-3 pe-4 text-end font-medium">Penjualan kotor</th>
            <th class="py-3 pe-4 text-end font-medium">Diskon</th>
            <th class="py-3 pe-4 text-end font-medium">Penjualan bersih</th>
            <th class="py-3 pe-4 text-end font-medium">HPP</th>
            <th class="py-3 text-end font-medium">Laba kotor</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($report['rows'] as $row)
            <tr class="border-b border-default last:border-0">
              <td class="py-3 pe-4 whitespace-nowrap">{{ $row['label'] }}</td>
              <td class="py-3 pe-4 text-end">{{ $row['transactions'] }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($row['gross']) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($row['discount']) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($row['net']) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($row['cost']) }}</td>
              <td class="py-3 text-end font-medium whitespace-nowrap {{ $row['profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ $rp($row['profit']) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="border-t border-default font-bold">
            <td class="py-3 pe-4">Total</td>
            <td class="py-3 pe-4 text-end">{{ $s['transactions'] }}</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($s['gross']) }}</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($s['discount']) }}</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($s['net']) }}</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ $rp($s['cost']) }}</td>
            <td class="py-3 text-end whitespace-nowrap">{{ $rp($s['profit']) }}</td>
          </tr>
        </tfoot>
      </x-ui.table>
    @endif
  </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
  @foreach ([['Per kasir', $report['byCashier'], 'Kasir'], ['Per metode bayar', $report['byMethod'], 'Metode']] as [$heading, $items, $col])
    <div class="card">
      <div class="card-body">
        <h3 class="mb-5 text-xl font-semibold text-muted">{{ $heading }}</h3>
        @if (empty($items))
          <p class="mb-0 py-4 text-center text-subtle">Belum ada data.</p>
        @else
          <x-ui.table>
            <thead>
              <tr class="border-b border-default text-sm text-subtle">
                <th class="py-3 pe-4 text-start font-medium">{{ $col }}</th>
                <th class="py-3 pe-4 text-end font-medium">Transaksi</th>
                <th class="py-3 text-end font-medium">Penjualan bersih</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($items as $item)
                <tr class="border-b border-default last:border-0">
                  <td class="py-3 pe-4">{{ $item['name'] }}</td>
                  <td class="py-3 pe-4 text-end">{{ $item['transactions'] }}</td>
                  <td class="py-3 text-end whitespace-nowrap">{{ $rp($item['net']) }}</td>
                </tr>
              @endforeach
            </tbody>
          </x-ui.table>
        @endif
      </div>
    </div>
  @endforeach
</div>
