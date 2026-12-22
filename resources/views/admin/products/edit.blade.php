<x-layouts.admin title="Ubah Produk">
  <x-ui.page-header title="Ubah Produk" :subtitle="$product->name" />
  @include('admin.products._form', [
    'action' => route('admin.products.update', $product),
    'method' => 'PUT',
    'submitLabel' => 'Simpan perubahan',
  ])
</x-layouts.admin>
