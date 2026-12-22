@php $t = $report['totals']; @endphp

<div class="mb-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-5">
  @foreach ([
    ['Jumlah produk', \App\Support\Format::qty($t['products']), ''],
    ['Nilai stok (harga beli)', \App\Support\Format::rupiah($t['stock_value']), 'text-primary'],
    ['Nilai jual stok', \App\Support\Format::rupiah($t['sale_value']), ''],
    ['Stok menipis', \App\Support\Format::qty($t['low']), $t['low'] > 0 ? 'text-warning' : ''],
    ['Stok habis', \App\Support\Format::qty($t['out']), $t['out'] > 0 ? 'text-danger' : ''],
  ] as [$label, $value, $tone])
    <div class="card">
      <div class="card-body">
        <p class="mb-1 text-sm text-subtle">{{ $label }}</p>
        <p class="m-0 text-[1.5rem] leading-tight font-bold {{ $tone ?: 'text-muted' }}">{{ $value }}</p>
      </div>
    </div>
  @endforeach
</div>

<div class="card">
  <div class="card-body">
    @if (empty($report['rows']))
      <p class="mb-0 py-6 text-center text-subtle">Tidak ada produk yang cocok.</p>
    @else
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">Produk</th>
            <th class="py-3 pe-4 text-start font-medium">Kategori</th>
            <th class="py-3 pe-4 text-end font-medium">Stok</th>
            <th class="py-3 pe-4 text-end font-medium">Minimum</th>
            <th class="py-3 pe-4 text-end font-medium">Harga beli</th>
            <th class="py-3 pe-4 text-end font-medium">Nilai stok</th>
            <th class="py-3 text-start font-medium">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($report['rows'] as $row)
            <tr class="border-b border-default last:border-0">
              <td class="py-3 pe-4">
                <span class="block font-medium">{{ $row['name'] }}</span>
                <span class="block text-xs text-subtle">{{ $row['barcode'] ?? 'Tanpa barcode' }}</span>
              </td>
              <td class="py-3 pe-4">{{ $row['category'] }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($row['stock']) }} {{ $row['unit'] }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($row['min_stock']) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($row['cost_price']) }}</td>
              <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($row['stock_value']) }}</td>
              <td class="py-3">
                @if ($row['status'] === 'out') <span class="badge badge-danger">Habis</span>
                @elseif ($row['status'] === 'low') <span class="badge badge-warning">Menipis</span>
                @else <span class="badge badge-primary">Aman</span> @endif
                @unless ($row['active']) <span class="badge badge-secondary">Nonaktif</span> @endunless
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="border-t border-default font-bold">
            <td colspan="5" class="py-3 pe-4 text-end">Total nilai stok</td>
            <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::rupiah($t['stock_value']) }}</td>
            <td></td>
          </tr>
        </tfoot>
      </x-ui.table>
    @endif
  </div>
</div>
