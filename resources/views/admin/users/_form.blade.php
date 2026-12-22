{{-- Variabel: $user, $action, $method (POST|PUT), $submitLabel --}}
@php
  $isSelf = $user->exists && $user->is(auth()->user());
  $editing = $user->exists;
@endphp
<form method="POST" action="{{ $action }}" class="max-w-2xl">
  @csrf
  @if ($method !== 'POST')
    @method($method)
  @endif

  <div class="card">
    <div class="card-body flex flex-col gap-5">
      <x-ui.field label="Nama lengkap" name="name">
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100"
               class="form-control @error('name') is-invalid @enderror" required />
      </x-ui.field>

      <x-ui.field label="Email (untuk login)" name="email">
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="150"
               class="form-control @error('email') is-invalid @enderror" autocomplete="off" required />
      </x-ui.field>

      <x-ui.field label="Peran" name="role" :hint="$isSelf ? 'Peran akun Anda sendiri tidak bisa diubah.' : 'Admin bisa mengelola semuanya. Kasir hanya bisa memakai halaman kasir.'">
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" @disabled($isSelf) required>
          <option value="kasir" @selected(old('role', $user->role) === 'kasir')>Kasir</option>
          <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
        </select>
        @if ($isSelf)
          <input type="hidden" name="role" value="{{ $user->role }}" />
        @endif
      </x-ui.field>

      <x-ui.field :label="$editing ? 'Password baru' : 'Password'" name="password"
                  :hint="$editing ? 'Kosongkan jika tidak ingin mengganti. Minimal 8 karakter, ada huruf dan angka.' : 'Minimal 8 karakter, ada huruf dan angka.'">
        <input type="password" id="password" name="password" autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror" @required(! $editing) />
      </x-ui.field>

      <x-ui.field label="Ulangi password" name="password_confirmation">
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control" />
      </x-ui.field>

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-subtle-neutral">Batal</a>
      </div>
    </div>
  </div>
</form>
