{{-- Kartu daftar + dialog ubah. Variabel: $heading, $placeholder, $items, $routes[store|update|destroy], $dialogId --}}
<div class="card">
  <div class="card-body">
    <h3 class="mb-5 text-xl font-semibold text-muted">{{ $heading }}</h3>

    <form method="POST" action="{{ route($routes['store']) }}" class="mb-6 flex gap-3">
      @csrf
      <input type="text" name="name" class="form-control flex-1" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}" maxlength="100" required />
      <button type="submit" class="btn btn-primary shrink-0">Tambah</button>
    </form>

    @if ($items->isEmpty())
      <p class="mb-0 text-subtle">Belum ada data.</p>
    @else
      <x-ui.table>
        <thead>
          <tr class="border-b border-default text-sm text-subtle">
            <th class="py-3 pe-4 text-start font-medium">Nama</th>
            <th class="py-3 pe-4 text-end font-medium">Produk</th>
            <th class="py-3"><span class="sr-only">Aksi</span></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($items as $item)
            <tr class="border-b border-default last:border-0">
              <td class="py-2 pe-4">{{ $item->name }}</td>
              <td class="py-2 pe-4 text-end">{{ $item->products_count }}</td>
              <td class="py-2 text-end whitespace-nowrap">
                <x-ui.action
                  data-edit-dialog="#{{ $dialogId }}"
                  data-action="{{ route($routes['update'], $item) }}"
                  data-name="{{ $item->name }}"
                >Ubah</x-ui.action>
                <form method="POST" action="{{ route($routes['destroy'], $item) }}" class="inline" data-confirm="Hapus &quot;{{ $item->name }}&quot;?">
                  @csrf
                  @method('DELETE')
                  <x-ui.action variant="danger" type="submit">Hapus</x-ui.action>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </x-ui.table>
    @endif
  </div>
</div>

<dialog id="{{ $dialogId }}" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-default p-0 text-muted shadow-xl backdrop:bg-black/40">
  <form method="POST" action="#" class="p-6">
    @csrf
    @method('PUT')
    <h2 class="mb-4 text-xl font-semibold text-muted">Ubah nama</h2>
    <input type="text" name="name" class="form-control mb-6" maxlength="100" aria-label="Nama" required />
    <div class="flex justify-end gap-3">
      <button type="button" class="btn btn-subtle-neutral" data-close-dialog>Batal</button>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</dialog>
