{{-- Variabel: $product, $categories, $units, $action, $method (POST|PUT), $submitLabel --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
  @csrf
  @if ($method !== 'POST')
    @method($method)
  @endif

  <div class="card">
    <div class="card-body flex flex-col gap-5">
      <x-ui.field label="Nama produk" name="name">
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="150"
               class="form-control @error('name') is-invalid @enderror" required />
      </x-ui.field>

      <x-ui.field label="Barcode" name="barcode" hint="Kosongkan jika produk tidak punya barcode.">
        <input type="text" id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}" maxlength="64"
               class="form-control @error('barcode') is-invalid @enderror" autocomplete="off" />
      </x-ui.field>

      <div class="grid gap-5 sm:grid-cols-2">
        <x-ui.field label="Kategori" name="category_id">
          <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
          </select>
        </x-ui.field>

        <x-ui.field label="Satuan" name="unit_id">
          <select id="unit_id" name="unit_id" class="form-select @error('unit_id') is-invalid @enderror" required>
            <option value="">Pilih satuan</option>
            @foreach ($units as $unit)
              <option value="{{ $unit->id }}" @selected(old('unit_id', $product->unit_id) == $unit->id)>{{ $unit->name }}</option>
            @endforeach
          </select>
        </x-ui.field>
      </div>

      @if ($categories->isEmpty() || $units->isEmpty())
        <p class="m-0 text-sm text-danger">
          Kategori atau satuan masih kosong.
          <a href="{{ route('admin.categories.index') }}" class="link link-primary font-medium">Buat dulu di sini</a>.
        </p>
      @endif

      <div class="grid gap-5 sm:grid-cols-2">
        <x-ui.field label="Harga beli (Rp)" name="cost_price">
          <input type="number" id="cost_price" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}"
                 min="0" step="1" inputmode="numeric" class="form-control @error('cost_price') is-invalid @enderror" required />
        </x-ui.field>
        <x-ui.field label="Harga jual (Rp)" name="selling_price">
          <input type="number" id="selling_price" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}"
                 min="0" step="1" inputmode="numeric" class="form-control @error('selling_price') is-invalid @enderror" required />
        </x-ui.field>
      </div>

      <div class="grid gap-5 sm:grid-cols-2">
        @if ($product->exists)
          <div class="form-field">
            <span class="form-label text-muted">Stok saat ini</span>
            <p class="m-0 flex min-h-12 items-center text-lg font-semibold text-muted">
              {{ \App\Support\Format::qty($product->stock) }} {{ $product->unit?->name }}
            </p>
            <p class="mt-1 mb-0 text-xs text-subtle">Stok diubah lewat Stok Masuk atau Stok Opname, bukan dari sini.</p>
          </div>
        @else
          <x-ui.field label="Stok awal" name="stock" hint="Boleh 0. Dicatat sebagai stok awal di riwayat stok.">
            <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" step="0.001"
                   class="form-control @error('stock') is-invalid @enderror" />
          </x-ui.field>
        @endif

        <x-ui.field label="Stok minimum" name="min_stock" hint="Peringatan muncul jika stok sama dengan atau di bawah angka ini.">
          <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 0) }}" min="0" step="0.001"
                 class="form-control @error('min_stock') is-invalid @enderror" />
        </x-ui.field>
      </div>

      <div class="form-check -ms-2.5">
        <input type="hidden" name="is_active" value="0" />
        <label for="is_active" class="form-check-input-wrapper">
          <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked((bool) old('is_active', $product->is_active)) />
        </label>
        <label for="is_active" class="form-check-label text-muted">Produk aktif (tampil di halaman kasir)</label>
      </div>

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-subtle-neutral">Batal</a>
      </div>
    </div>
  </div>

  {{-- gambar --}}
  <div class="card">
    <div class="card-body">
      <p class="form-label mb-3 text-muted">Gambar produk</p>
      <img id="image-preview" src="{{ $product->image_url }}" alt="Pratinjau gambar produk" width="400" height="300"
           class="mb-4 aspect-[4/3] w-full rounded-xl bg-secondary-lighter object-cover" />
      <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
             class="form-control @error('image') is-invalid @enderror" aria-label="Pilih gambar produk" />
      <p class="mt-2 mb-0 text-xs text-subtle">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
      @error('image')
        <p class="mt-2 mb-0 text-sm text-danger" role="alert">{{ $message }}</p>
      @enderror

      @if ($product->image)
        <div class="form-check mt-4 -ms-2.5">
          <label for="remove_image" class="form-check-input-wrapper">
            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1" />
          </label>
          <label for="remove_image" class="form-check-label text-muted">Hapus gambar saat ini</label>
        </div>
      @endif
    </div>
  </div>
</form>

@push('scripts')
  <script>
    // Pratinjau gambar yang baru dipilih
    document.getElementById('image').addEventListener('change', (event) => {
      const file = event.target.files[0];
      if (file) document.getElementById('image-preview').src = URL.createObjectURL(file);
    });
  </script>
@endpush
