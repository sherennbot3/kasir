@props(['title', 'subtitle' => null])
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title }}{{ $subtitle ? ' – ' . $subtitle : '' }}</title>
    @vite(['resources/css/admin.css'])
    <style>
      @page { size: A4; margin: 12mm; }
      body { background: #fff; }
      @media print { .no-print { display: none !important; } }
    </style>
  </head>
  <body class="bg-white p-6 text-muted">
    <header class="mb-6 border-b border-default pb-4">
      <p class="mb-1 text-sm text-subtle">{{ \App\Models\Setting::get('store_name', config('app.name')) }}</p>
      <h1 class="mb-1 text-2xl font-bold text-muted">{{ $title }}</h1>
      @if ($subtitle)<p class="m-0 text-base text-subtle">{{ $subtitle }}</p>@endif
    </header>

    {{ $slot }}

    <footer class="mt-8 text-xs text-subtle">
      Dicetak oleh {{ auth()->user()->name }} pada {{ now()->translatedFormat('d F Y, H:i') }}
    </footer>

    <div class="no-print mt-6 flex gap-3">
      <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
      <button type="button" class="btn btn-subtle-neutral" onclick="window.close()">Tutup</button>
    </div>

    <script>
      // ?print=1 : langsung membuka dialog cetak. Pilih "Simpan sebagai PDF" untuk menyimpan.
      if (new URLSearchParams(location.search).has('print')) {
        window.addEventListener('load', () => setTimeout(() => window.print(), 400));
      }
    </script>
  </body>
</html>
