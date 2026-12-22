<x-layouts.admin title="Pengguna">
  <x-ui.page-header title="Pengguna" subtitle="Kelola akun admin dan kasir.">
    <x-slot:actions>
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <x-icons.plus size="18" /> Tambah Pengguna
      </a>
    </x-slot:actions>
  </x-ui.page-header>

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 grid gap-3 md:grid-cols-[1fr_11rem_11rem_auto]">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email" aria-label="Cari pengguna" />
        <select name="role" class="form-select" aria-label="Peran">
          <option value="">Semua peran</option>
          <option value="admin" @selected(request('role') === 'admin')>Admin</option>
          <option value="kasir" @selected(request('role') === 'kasir')>Kasir</option>
        </select>
        <select name="status" class="form-select" aria-label="Status">
          <option value="">Semua status</option>
          <option value="active" @selected(request('status') === 'active')>Aktif</option>
          <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
        </select>
        <div class="flex gap-3">
          <button type="submit" class="btn btn-primary">Terapkan</button>
          @if (request()->hasAny(['q', 'role', 'status']))
            <a href="{{ route('admin.users.index') }}" class="btn btn-subtle-neutral">Reset</a>
          @endif
        </div>
      </form>

      @if ($users->isEmpty())
        <p class="mb-0 py-8 text-center text-subtle">Tidak ada pengguna yang cocok.</p>
      @else
        <x-ui.table>
          <thead>
            <tr class="border-b border-default text-sm text-subtle">
              <th class="py-3 pe-4 text-start font-medium">Nama</th>
              <th class="py-3 pe-4 text-start font-medium">Email</th>
              <th class="py-3 pe-4 text-start font-medium">Peran</th>
              <th class="py-3 pe-4 text-start font-medium">Status</th>
              <th class="py-3"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($users as $user)
              @php $isSelf = $user->is(auth()->user()); @endphp
              <tr class="border-b border-default last:border-0">
                <td class="py-3 pe-4 font-medium">
                  {{ $user->name }}
                  @if ($isSelf)<span class="ms-1 text-xs font-normal text-subtle">(Anda)</span>@endif
                </td>
                <td class="py-3 pe-4">{{ $user->email }}</td>
                <td class="py-3 pe-4">
                  @if ($user->isAdmin()) <span class="badge badge-primary">Admin</span> @else <span class="badge badge-secondary">Kasir</span> @endif
                </td>
                <td class="py-3 pe-4">
                  @if ($user->isActive()) <span class="text-muted">Aktif</span> @else <span class="badge badge-danger">Nonaktif</span> @endif
                </td>
                <td class="py-3 text-end whitespace-nowrap">
                  <x-ui.action :href="route('admin.users.edit', $user)">Ubah</x-ui.action>
                  @unless ($isSelf)
                    @if ($user->isActive())
                      <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="inline"
                            data-confirm="Nonaktifkan akun &quot;{{ $user->name }}&quot;? Orang ini akan langsung keluar dan tidak bisa masuk lagi."
                            data-confirm-yes="Ya, nonaktifkan">
                        @csrf
                        @method('PATCH')
                        <x-ui.action variant="danger" type="submit">Nonaktifkan</x-ui.action>
                      </form>
                    @else
                      <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <x-ui.action type="submit">Aktifkan</x-ui.action>
                      </form>
                    @endif
                  @endunless
                </td>
              </tr>
            @endforeach
          </tbody>
        </x-ui.table>

        <div class="mt-6">{{ $users->links('vendor.pagination.admin') }}</div>
      @endif
    </div>
  </div>
</x-layouts.admin>
