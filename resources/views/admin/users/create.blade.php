<x-layouts.admin title="Tambah Pengguna">
  <x-ui.page-header title="Tambah Pengguna" subtitle="Buat akun baru untuk kasir atau admin." />
  @include('admin.users._form', ['action' => route('admin.users.store'), 'method' => 'POST', 'submitLabel' => 'Simpan akun'])
</x-layouts.admin>
