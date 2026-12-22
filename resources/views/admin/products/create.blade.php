<x-layouts.admin title="Tambah Produk">
  <x-ui.page-header title="Tambah Produk" subtitle="Isi data produk baru." />
  @include('admin.products._form', [
    'action' => route('admin.products.store'),
    'method' => 'POST',
    'submitLabel' => 'Simpan produk',
  ])
</x-layouts.admin>
