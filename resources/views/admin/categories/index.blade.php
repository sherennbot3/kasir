<x-layouts.admin title="Kategori & Satuan">
  <x-ui.page-header title="Kategori & Satuan" subtitle="Pengelompokan produk dan satuan jualnya." />

  <div class="grid items-start gap-6 lg:grid-cols-2">
    @include('admin.categories._card', [
      'heading' => 'Kategori',
      'placeholder' => 'Nama kategori baru',
      'items' => $categories,
      'routes' => ['store' => 'admin.categories.store', 'update' => 'admin.categories.update', 'destroy' => 'admin.categories.destroy'],
      'dialogId' => 'edit-category-dialog',
    ])

    @include('admin.categories._card', [
      'heading' => 'Satuan',
      'placeholder' => 'Satuan baru (pcs, kg, ...)',
      'items' => $units,
      'routes' => ['store' => 'admin.units.store', 'update' => 'admin.units.update', 'destroy' => 'admin.units.destroy'],
      'dialogId' => 'edit-unit-dialog',
    ])
  </div>
</x-layouts.admin>
