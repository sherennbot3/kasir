<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Struk {{ $sale->invoice_no }}</title>
    <style>
      /* Struk thermal 80 mm. Untuk kertas 58 mm ubah --paper menjadi 48mm. */
      :root { --paper: 72mm; }
      * { box-sizing: border-box; }
      body { margin: 0; background: #f3f4f6; color: #000; font: 12px/1.4 "Courier New", ui-monospace, monospace; }
      .receipt { width: var(--paper); margin: 16px auto; padding: 8px; background: #fff; }
      .center { text-align: center; }
      .name { font-size: 15px; font-weight: 700; }
      .muted { color: #333; }
      hr { border: 0; border-top: 1px dashed #000; margin: 8px 0; }
      .row { display: flex; justify-content: space-between; gap: 8px; }
      .row > span:last-child { text-align: right; white-space: nowrap; }
      .item { margin-bottom: 4px; }
      .total { font-size: 14px; font-weight: 700; }
      .void { margin: 8px 0; padding: 4px; border: 2px solid #000; text-align: center; font-weight: 700; }
      .actions { display: flex; justify-content: center; gap: 8px; padding: 0 0 24px; }
      .actions button { min-height: 44px; padding: 0 20px; border: 1px solid #6b7280; border-radius: 8px; background: #fff; font: 14px system-ui, sans-serif; cursor: pointer; }
      .actions button.primary { background: #0f766e; border-color: #0f766e; color: #fff; }
      @page { size: 80mm auto; margin: 0; }
      @media print {
        body { background: #fff; }
        .receipt { margin: 0; width: 100%; padding: 2mm 4mm; }
        .no-print { display: none !important; }
      }
    </style>
  </head>
  <body>
    <main class="receipt">
      <div class="center">
        <div class="name">{{ $store['name'] }}</div>
        @if ($store['address'])<div class="muted">{{ $store['address'] }}</div>@endif
        @if ($store['phone'])<div class="muted">Telp {{ $store['phone'] }}</div>@endif
      </div>
      <hr />

      <div class="row"><span>No</span><span>{{ $sale->invoice_no }}</span></div>
      <div class="row"><span>Tanggal</span><span>{{ $sale->created_at->translatedFormat('d/m/Y H:i') }}</span></div>
      <div class="row"><span>Kasir</span><span>{{ $sale->cashier->name }}</span></div>
      <hr />

      @foreach ($sale->items as $item)
        <div class="item">
          <div>{{ $item->product_name }}</div>
          <div class="row">
            <span>{{ \App\Support\Format::qty($item->qty) }} x {{ \App\Support\Format::qty($item->price) }}</span>
            <span>{{ \App\Support\Format::qty($item->subtotal) }}</span>
          </div>
        </div>
      @endforeach
      <hr />

      <div class="row"><span>Subtotal</span><span>{{ \App\Support\Format::rupiah($sale->subtotal) }}</span></div>
      @if ($sale->discount > 0)
        <div class="row"><span>Diskon</span><span>-{{ \App\Support\Format::rupiah($sale->discount) }}</span></div>
      @endif
      <div class="row total"><span>TOTAL</span><span>{{ \App\Support\Format::rupiah($sale->total) }}</span></div>
      <div class="row"><span>{{ \App\Models\Sale::PAYMENT_METHODS[$sale->payment_method] ?? $sale->payment_method }}</span><span>{{ \App\Support\Format::rupiah($sale->paid_amount) }}</span></div>
      <div class="row"><span>Kembali</span><span>{{ \App\Support\Format::rupiah($sale->change_amount) }}</span></div>

      @if ($sale->isVoid())
        <div class="void">TRANSAKSI DIBATALKAN</div>
      @endif

      <hr />
      <div class="center muted">{{ $store['footer'] }}</div>
    </main>

    <div class="actions no-print">
      <button type="button" class="primary" onclick="window.print()">Cetak</button>
      <button type="button" onclick="window.close()">Tutup</button>
    </div>

    <script>
      // ?print=1 : langsung membuka dialog cetak (dipakai tombol Cetak struk di halaman kasir)
      if (new URLSearchParams(location.search).has('print')) {
        window.addEventListener('load', () => setTimeout(() => window.print(), 150));
      }
    </script>
  </body>
</html>
