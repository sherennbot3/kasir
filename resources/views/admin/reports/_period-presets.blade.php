@php
  $presets = [
    'Hari ini'        => [now()->toDateString(), now()->toDateString()],
    '7 hari terakhir' => [now()->subDays(6)->toDateString(), now()->toDateString()],
    'Bulan ini'       => [now()->startOfMonth()->toDateString(), now()->toDateString()],
    'Bulan lalu'      => [now()->subMonthNoOverflow()->startOfMonth()->toDateString(), now()->subMonthNoOverflow()->endOfMonth()->toDateString()],
  ];
@endphp
<div class="mb-4 flex flex-wrap gap-2">
  @foreach ($presets as $label => [$presetFrom, $presetTo])
    <a href="{{ route($routeName, array_merge(request()->except(['from', 'to', 'page', 'export', 'print']), ['from' => $presetFrom, 'to' => $presetTo])) }}"
       class="inline-flex min-h-9 items-center rounded-full border border-default px-4 text-sm text-muted no-underline hover:bg-primary-lighter">{{ $label }}</a>
  @endforeach
</div>
