@php $t = $report['totals']; @endphp

<div class="mb-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
  @foreach ([
    ['Produk terjual', \App\Support\Format::qty($t['products']), ''],
    ['Penjualan', \App\Support\Format::rupiah($t['revenue']), 'text-primary'],
    ['HPP (harga beli)', \App\Support\Format::rupiah($t['cost']), ''],
    ['Laba kotor', \App\Support\Format::rupiah($t['profit']), $t['profit'] >= 0 ? 'text-success' : 'text-danger'],
  ] as [$label, $value, $tone])
    <div class="card">
      <div class="card-body">
        <p class="mb-1 text-sm text-subtle">{{ $label }}</p>
        <p class="m-0 text-[1.75rem] leading-tight font-bold {{ $tone ?: 'text-muted' }}">{{ $value }}</p>
      </div>
    </div>
  @endforeach
</div>

<div class="card">
  <div class="card-body">
    @if (empty($report['rows']))
      <p class="mb-0 py-6 text-center text-subtle">Tidak ada penjualan pada periode ini.</p>
    @else
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">#</th>
            <th class="py-3 pe-4 text-start font-medium">Produk</th>
            <th class="py-3 pe-4 text-start font-medium">Kategori</th>
            <th class="py-3 pe-4 text-end font-medium">Terjual</th>
            <th class="py-3 pe-4 text-end font-medium">Penjualan</th>
            <th class="py-3 pe-4 text-end font-medium">HPP</th>
            <th class="py-3 text-end font-medium">Laba kotor</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($report['rows'] as $i => $row)
            <tr class="border-b border-default last:border-0">
              <td class="py-3 pe-4 text-subtle">{{ $i + 1 }}</td>
              <td class="py-3 pe-4 font-medium">{{ $row['name'] }}</td>
              <td class="py-3 pe-4">{{ $row['category'] }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($row['qty']) }} {{ $row['unit'] }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($row['revenue']) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($row['cost']) }}</td>
              <td class="py-3 text-end font-medium whitespace-nowrap {{ $row['profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Format::rupiah($row['profit']) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="border-t border-default font-bold">
            <td colspan="4" class="py-3 pe-4 text-end">Total</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($t['revenue']) }}</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($t['cost']) }}</td>
            <td class="py-3 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($t['profit']) }}</td>
          </tr>
        </tfoot>
      </x-ui.table>
      <p class="mt-4 mb-0 text-xs text-subtle">Penjualan per produk adalah jumlah harga item, belum dikurangi diskon transaksi.</p>
    @endif
  </div>
</div>
