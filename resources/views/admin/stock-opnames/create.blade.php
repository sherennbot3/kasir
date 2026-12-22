@php
  $countErrors = collect($errors->messages())->filter(fn ($messages, $key) => str_starts_with($key, 'counts'))->flatten()->unique();
@endphp
<x-layouts.admin title="Opname Baru">
  <x-ui.page-header title="Opname Baru" subtitle="Isi kolom Stok fisik sesuai hasil hitung. Produk yang dikosongkan tidak diubah." />

  <form id="opname-form" method="POST" action="{{ route('admin.stock-opnames.store') }}"
        data-confirm="Simpan hasil opname? Stok produk yang berselisih akan disesuaikan ke angka fisik, dan ini tidak bisa dibatalkan."
        data-confirm-yes="Ya, simpan" class="flex flex-col gap-6">
    @csrf

    <div class="card">
      <div class="card-body grid gap-5 md:grid-cols-2">
        <x-ui.field label="Tanggal opname" name="opname_at">
          <input type="datetime-local" id="opname_at" name="opname_at" value="{{ old('opname_at', now()->format('Y-m-d\TH:i')) }}"
                 class="form-control @error('opname_at') is-invalid @enderror" required />
        </x-ui.field>
        <x-ui.field label="Catatan (opsional)" name="note">
          <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="1000"
                 class="form-control @error('note') is-invalid @enderror" placeholder="Contoh: opname akhir bulan, rak depan" />
        </x-ui.field>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        @if ($countErrors->isNotEmpty())
          <div class="mb-5 rounded-xl bg-danger-lighter px-5 py-4 text-base text-danger-darker" role="alert">
            @foreach ($countErrors as $message)
              <p class="m-0">{{ $message }}</p>
            @endforeach
          </div>
        @endif

        <p class="mb-5 rounded-xl bg-warning-lighter px-5 py-4 text-sm text-warning-darker">
          Lakukan opname saat toko sepi atau tutup. Selisih dihitung terhadap stok sistem pada saat Anda menekan Simpan.
        </p>

        <div class="mb-5 grid gap-3 md:grid-cols-[1fr_14rem_auto] md:items-center">
          <input type="search" id="opname-search" class="form-control" autocomplete="off"
                 placeholder="Cari nama atau scan barcode, lalu Enter" aria-label="Cari produk" />
          <select id="opname-category" class="form-select" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
          <p class="m-0 text-sm text-subtle whitespace-nowrap">Terisi <b id="filled-count" class="text-muted">0</b> dari {{ $products->count() }} produk</p>
        </div>

        @if ($products->isEmpty())
          <p class="mb-0 py-8 text-center text-subtle">Belum ada produk.</p>
        @else
          <x-ui.table>
            <thead>
              <tr class="border-b border-default text-sm text-subtle">
                <th class="py-3 pe-4 text-start font-medium">Produk</th>
                <th class="py-3 pe-4 text-end font-medium">Stok sistem</th>
                <th class="py-3 pe-4 text-start font-medium">Stok fisik</th>
                <th class="py-3 text-end font-medium">Selisih</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($products as $product)
                <tr data-row class="border-b border-default last:border-0"
                    data-name="{{ mb_strtolower($product->name) }}"
                    data-barcode="{{ $product->barcode }}"
                    data-category="{{ $product->category_id }}"
                    data-system="{{ $product->stock }}">
                  <td class="py-3 pe-4">
                    <span class="block font-medium">{{ $product->name }}</span>
                    <span class="block text-xs text-subtle">{{ $product->category->name }} · {{ $product->barcode ?? 'Tanpa barcode' }}</span>
                  </td>
                  <td class="py-3 pe-4 text-end whitespace-nowrap">{{ \App\Support\Format::qty($product->stock) }} {{ $product->unit->name }}</td>
                  <td class="py-3 pe-4">
                    <input type="number" data-count name="counts[{{ $product->id }}]" value="{{ old('counts.' . $product->id) }}"
                           min="0" step="0.001" inputmode="decimal" aria-label="Stok fisik {{ $product->name }}"
                           class="form-control w-32 text-end {{ $errors->has('counts.' . $product->id) ? 'is-invalid' : '' }}" />
                  </td>
                  <td class="py-3 text-end font-medium whitespace-nowrap" data-diff></td>
                </tr>
              @endforeach
            </tbody>
          </x-ui.table>

          <div class="flex flex-wrap gap-3 pt-6">
            <button type="submit" class="btn btn-primary">Simpan hasil opname</button>
            <a href="{{ route('admin.stock-opnames.index') }}" class="btn btn-subtle-neutral">Batal</a>
          </div>
        @endif
      </div>
    </div>
  </form>

  @push('scripts')
    <script>
      (() => {
        const form = document.getElementById('opname-form');
        const rows = [...document.querySelectorAll('[data-row]')];
        const search = document.getElementById('opname-search');
        const category = document.getElementById('opname-category');
        const filled = document.getElementById('filled-count');
        const fmt = (v) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 3 }).format(v);
        const inputOf = (row) => row.querySelector('[data-count]');
        const visibleRows = () => rows.filter((r) => !r.hidden);

        function applyFilter() {
          const q = search.value.trim().toLowerCase();
          const c = category.value;
          rows.forEach((r) => {
            const matchText = !q || r.dataset.name.includes(q) || r.dataset.barcode.toLowerCase().includes(q);
            const matchCategory = !c || r.dataset.category === c;
            r.hidden = !(matchText && matchCategory);
          });
        }

        function updateRow(row) {
          const input = inputOf(row);
          const out = row.querySelector('[data-diff]');
          if (input.value === '') {
            out.textContent = '';
            return;
          }
          const diff = Math.round((parseFloat(input.value) - parseFloat(row.dataset.system)) * 1000) / 1000;
          out.textContent = diff === 0 ? 'Sesuai' : (diff > 0 ? '+' : '') + fmt(diff);
          out.className = 'py-3 text-end font-medium whitespace-nowrap ' + (diff === 0 ? 'text-subtle' : diff > 0 ? 'text-success' : 'text-danger');
        }

        function updateFilled() {
          filled.textContent = rows.filter((r) => inputOf(r).value !== '').length;
        }

        search.addEventListener('input', applyFilter);
        category.addEventListener('change', applyFilter);

        // Scan barcode + Enter: loncat ke kolom stok fisik produk pertama yang tampil
        search.addEventListener('keydown', (e) => {
          if (e.key !== 'Enter') return;
          e.preventDefault();
          const first = visibleRows()[0];
          if (first) {
            inputOf(first).focus();
            inputOf(first).select();
          }
        });

        // Enter di kolom stok fisik: pindah ke baris berikutnya (jangan kirim form)
        form.addEventListener('keydown', (e) => {
          if (e.key !== 'Enter' || !e.target.matches('[data-count]')) return;
          e.preventDefault();
          const list = visibleRows();
          const next = list[list.indexOf(e.target.closest('[data-row]')) + 1];
          if (next) {
            inputOf(next).focus();
          } else {
            search.focus();
            search.select();
          }
        });

        form.addEventListener('input', (e) => {
          if (!e.target.matches('[data-count]')) return;
          updateRow(e.target.closest('[data-row]'));
          updateFilled();
        });

        // Hanya kirim kolom yang diisi, supaya tidak melewati batas jumlah input PHP
        form.addEventListener('formdata', (e) => {
          for (const [key, value] of [...e.formData.entries()]) {
            if (key.startsWith('counts[') && value === '') e.formData.delete(key);
          }
        });

        rows.forEach(updateRow);
        updateFilled();
        search.focus();
      })();
    </script>
  @endpush
</x-layouts.admin>
