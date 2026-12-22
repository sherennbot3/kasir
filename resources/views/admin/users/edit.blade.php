<x-layouts.admin title="Ubah Pengguna">
  <x-ui.page-header title="Ubah Pengguna" :subtitle="$user->name" />
  @include('admin.users._form', ['action' => route('admin.users.update', $user), 'method' => 'PUT', 'submitLabel' => 'Simpan perubahan'])
</x-layouts.admin>
