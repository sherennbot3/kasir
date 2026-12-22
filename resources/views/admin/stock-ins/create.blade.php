@php
  $itemErrors = collect($errors->messages())->filter(fn ($messages, $key) => str_starts_with($key, 'items'))->flatten()->unique();
@endphp
<x-layouts.admin title="Stok Masuk Baru">
  <x-ui.page-header title="Stok Masuk Baru" subtitle="Catat barang yang diterima. Stok dan harga beli produk akan diperbarui otomatis." />

  <form id="stock-in-form" method="POST" action="{{ route('admin.stock-ins.store') }}" class="flex flex-col gap-6">
    @csrf

    <div class="card">
      <div class="card-body grid gap-5 md:grid-cols-3">
        <x-ui.field label="Tanggal terima" name="received_at">
          <input type="datetime-local" id="received_at" name="received_at"
                 value="{{ old('received_at', now()->format('Y-m-d\TH:i')) }}"
                 class="form-control @error('received_at') is-invalid @enderror" required />
        </x-ui.field>
        <x-ui.field label="Pemasok (opsional)" name="supplier_name">
          <input type="text" id="supplier_name" name="supplier_name" value="{{ old('supplier_name') }}" maxlength="150"
                 class="form-control @error('supplier_name') is-invalid @enderror" placeholder="Nama toko / sales" />
        </x-ui.field>
        <x-ui.field label="Catatan (opsional)" name="note">
          <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="1000"
                 class="form-control @error('note') is-invalid @enderror" placeholder="Nomor nota pemasok, dll." />
        </x-ui.field>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h3 class="mb-5 text-xl font-semibold text-muted">Produk diterima</h3>

        @if ($itemErrors->isNotEmpty())
          <div class="mb-5 rounded-xl bg-danger-lighter px-5 py-4 text-base text-danger-darker" role="alert">
            @foreach ($itemErrors as $message)
              <p class="m-0">{{ $message }}</p>
            @endforeach
          </div>
        @endif

        <div class="mb-5">
          <label for="product-search" class="form-label text-muted">Cari produk atau scan barcode</label>
          <input type="text" id="product-search" list="product-options" class="form-control" autocomplete="off"
                 placeholder="Ketik nama produk, atau scan barcode lalu tekan Enter" />
          <datalist id="product-options"></datalist>
          <p id="search-msg" class="mt-2 mb-0 min-h-5 text-sm text-danger" role="status"></p>
        </div>

        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Produk</th>
              <th class="py-3 pe-4 text-start font-medium">Jumlah</th>
              <th class="py-3 pe-4 text-start font-medium">Harga beli (Rp)</th>
              <th class="py-3 pe-4 text-end font-medium">Subtotal</th>
              <th class="py-3"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody id="items-body">
            <tr id="items-empty">
              <td colspan="5" class="py-8 text-center text-subtle">Belum ada produk. Cari dan pilih produk di atas.</td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="border-t border-default text-lg font-bold">
              <td colspan="3" class="py-4 pe-4 text-end">Total</td>
              <td id="items-total" class="py-4 text-end whitespace-nowrap text-primary">Rp 0</td>
              <td></td>
            </tr>
          </tfoot>
        </x-ui.table>

        <div class="flex flex-wrap gap-3 pt-6">
          <button type="submit" class="btn btn-primary">Simpan stok masuk</button>
          <a href="{{ route('admin.stock-ins.index') }}" class="btn btn-subtle-neutral">Batal</a>
        </div>
      </div>
    </div>
  </form>

  @push('scripts')
    <script>
      (() => {
        const products = @json($products);
        const initialItems = @json($initialItems);

        const rupiah = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(v || 0));
        const fmtQty = (v) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 3 }).format(v);
        const label = (p) => p.barcode ? `${p.name} (${p.barcode})` : `${p.name} (ID ${p.id})`;

        const byId = new Map(products.map((p) => [String(p.id), p]));
        const byBarcode = new Map(products.filter((p) => p.barcode).map((p) => [p.barcode, p]));
        const byLabel = new Map(products.map((p) => [label(p), p]));

        const form = document.getElementById('stock-in-form');
        const body = document.getElementById('items-body');
        const emptyRow = document.getElementById('items-empty');
        const search = document.getElementById('product-search');
        const message = document.getElementById('search-msg');
        let counter = 0;

        // isi daftar pilihan pencarian
        const list = document.getElementById('product-options');
        products.forEach((p) => {
          const option = document.createElement('option');
          option.value = label(p);
          list.appendChild(option);
        });

        function recalc() {
          let total = 0;
          body.querySelectorAll('tr[data-product]').forEach((row) => {
            const qty = parseFloat(row.querySelector('[data-qty]').value) || 0;
            const cost = parseFloat(row.querySelector('[data-cost]').value) || 0;
            const subtotal = Math.round(qty * cost);
            row.querySelector('[data-subtotal]').textContent = rupiah(subtotal);
            total += subtotal;
          });
          document.getElementById('items-total').textContent = rupiah(total);
          emptyRow.hidden = body.querySelector('tr[data-product]') !== null;
        }

        function addRow(product, qty = '', cost = null) {
          const existing = body.querySelector(`tr[data-product="${product.id}"]`);
          if (existing) {
            existing.querySelector('[data-qty]').focus();
            return;
          }

          const i = counter++;
          const row = document.createElement('tr');
          row.dataset.product = product.id;
          row.className = 'border-b border-default last:border-0';
          row.innerHTML = `
            <td class="py-3 pe-4">
              <input type="hidden" name="items[${i}][product_id]" value="${product.id}" />
              <span class="block font-medium" data-name></span>
              <span class="block text-xs text-subtle" data-meta></span>
            </td>
            <td class="py-3 pe-4"><input type="number" name="items[${i}][qty]" data-qty min="0.001" step="0.001" class="form-control w-28 text-end" aria-label="Jumlah" required /></td>
            <td class="py-3 pe-4"><input type="number" name="items[${i}][cost_price]" data-cost min="0" step="1" inputmode="numeric" class="form-control w-36 text-end" aria-label="Harga beli" required /></td>
            <td class="py-3 pe-4 text-end whitespace-nowrap" data-subtotal>Rp 0</td>
            <td class="py-3 text-end"><button type="button" data-remove class="inline-flex min-h-9 cursor-pointer items-center rounded-lg px-3 text-sm font-medium text-danger hover:bg-danger-lighter">Hapus</button></td>
          `;
          row.querySelector('[data-name]').textContent = product.name;
          row.querySelector('[data-meta]').textContent = `${product.unit} · stok sekarang ${fmtQty(product.stock)}`;
          row.querySelector('[data-qty]').value = qty;
          row.querySelector('[data-cost]').value = cost ?? product.cost_price;
          body.appendChild(row);
          recalc();
          row.querySelector('[data-qty]').focus();
        }

        function pick() {
          const value = search.value.trim();
          if (!value) return false;
          const product = byBarcode.get(value) || byLabel.get(value);
          if (!product) return false;
          message.textContent = '';
          search.value = '';
          addRow(product);
          return true;
        }

        search.addEventListener('input', () => {
          message.textContent = '';
          if (byLabel.has(search.value)) pick(); // dipilih dari daftar
        });
        search.addEventListener('keydown', (event) => {
          if (event.key !== 'Enter') return;
          event.preventDefault(); // jangan kirim form saat scan barcode
          if (!pick() && search.value.trim()) message.textContent = 'Produk tidak ditemukan. Cek nama atau barcode.';
        });

        body.addEventListener('input', recalc);
        body.addEventListener('click', (event) => {
          const remove = event.target.closest('[data-remove]');
          if (remove) {
            remove.closest('tr').remove();
            recalc();
          }
        });

        form.addEventListener('submit', (event) => {
          if (!body.querySelector('tr[data-product]')) {
            event.preventDefault();
            message.textContent = 'Tambahkan minimal satu produk.';
            search.focus();
          }
        });

        initialItems.forEach((item) => {
          const product = byId.get(String(item.product_id));
          if (product) addRow(product, item.qty, item.cost_price === '' ? null : item.cost_price);
        });
        recalc();
        search.focus();
      })();
    </script>
  @endpush
</x-layouts.admin>
