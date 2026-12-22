@php
  $reports = [
    ['Penjualan & Laba', 'Omzet, HPP, dan laba kotor per hari atau bulan, plus rekap per kasir dan metode bayar.', 'admin.reports.sales', 'chart-column'],
    ['Produk Terjual', 'Produk apa yang paling laku dan paling menguntungkan pada periode tertentu.', 'admin.reports.products', 'gift'],
    ['Stok', 'Posisi stok saat ini beserta nilainya, dan produk yang menipis atau habis.', 'admin.reports.stock', 'download'],
  ];
@endphp
<x-layouts.admin title="Laporan">
  <x-ui.page-header title="Laporan" subtitle="Pilih laporan. Semuanya bisa diekspor ke Excel (CSV) atau dicetak sebagai PDF." />

  <div class="grid gap-6 md:grid-cols-3">
    @foreach ($reports as [$name, $desc, $route, $icon])
      <a href="{{ route($route) }}" class="card no-underline transition hover:shadow-md">
        <div class="card-body">
          <span class="mb-4 flex size-14 items-center justify-center rounded-full bg-primary-lighter text-primary">
            <x-dynamic-component :component="'icons.' . $icon" size="26" class="stroke-[1.5]" />
          </span>
          <h3 class="mb-2 text-xl font-semibold text-muted">{{ $name }}</h3>
          <p class="m-0 text-base text-subtle">{{ $desc }}</p>
        </div>
      </a>
    @endforeach
  </div>
</x-layouts.admin>
