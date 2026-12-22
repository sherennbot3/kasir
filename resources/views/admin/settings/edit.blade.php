<x-layouts.admin title="Pengaturan Toko">
  <x-ui.page-header title="Pengaturan Toko" subtitle="Data ini tampil di bagian atas dan bawah struk, serta di laporan cetak." />

  <div class="grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
    <form method="POST" action="{{ route('admin.settings.update') }}">
      @csrf
      @method('PUT')
      <div class="card">
        <div class="card-body flex flex-col gap-5">
          <x-ui.field label="Nama toko" name="store_name">
            <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $values['store_name']) }}" maxlength="100"
                   class="form-control @error('store_name') is-invalid @enderror" required />
          </x-ui.field>
          <x-ui.field label="Alamat" name="store_address">
            <input type="text" id="store_address" name="store_address" value="{{ old('store_address', $values['store_address']) }}" maxlength="255"
                   class="form-control @error('store_address') is-invalid @enderror" />
          </x-ui.field>
          <x-ui.field label="Nomor telepon" name="store_phone">
            <input type="text" id="store_phone" name="store_phone" value="{{ old('store_phone', $values['store_phone']) }}" maxlength="30"
                   class="form-control @error('store_phone') is-invalid @enderror" />
          </x-ui.field>
          <x-ui.field label="Teks di bawah struk" name="receipt_footer">
            <input type="text" id="receipt_footer" name="receipt_footer" value="{{ old('receipt_footer', $values['receipt_footer']) }}" maxlength="200"
                   class="form-control @error('receipt_footer') is-invalid @enderror" />
          </x-ui.field>
          <div class="pt-2"><button type="submit" class="btn btn-primary">Simpan pengaturan</button></div>
        </div>
      </div>
    </form>

    {{-- pratinjau struk --}}
    <div class="card">
      <div class="card-body">
        <p class="mb-3 text-sm text-subtle">Pratinjau struk</p>
        <div class="rounded-lg border border-dashed border-default bg-white p-4 text-center font-mono text-xs text-muted">
          <p class="mb-0 text-base font-bold">{{ old('store_name', $values['store_name']) }}</p>
          @if (old('store_address', $values['store_address']))<p class="mb-0">{{ old('store_address', $values['store_address']) }}</p>@endif
          @if (old('store_phone', $values['store_phone']))<p class="mb-0">Telp {{ old('store_phone', $values['store_phone']) }}</p>@endif
          <p class="my-3">- - - - - - - - - - - - - - - -</p>
          <p class="mb-3">(daftar barang)</p>
          <p class="mb-3">- - - - - - - - - - - - - - - -</p>
          <p class="mb-0">{{ old('receipt_footer', $values['receipt_footer']) }}</p>
        </div>
      </div>
    </div>
  </div>
</x-layouts.admin>
