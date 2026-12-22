<x-layouts.admin title="Profil & Password">
  <x-ui.page-header title="Profil & Password" subtitle="Ubah nama dan password akun Anda." />

  <form method="POST" action="{{ route('profile.update') }}" class="max-w-2xl">
    @csrf
    @method('PUT')
    <div class="card">
      <div class="card-body flex flex-col gap-5">
        <div class="form-field">
          <span class="form-label text-muted">Email</span>
          <p class="m-0 flex min-h-12 items-center text-base text-muted">{{ auth()->user()->email }}</p>
        </div>

        <x-ui.field label="Nama lengkap" name="name">
          <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="100"
                 class="form-control @error('name') is-invalid @enderror" required />
        </x-ui.field>

        <hr class="m-0 border-default" />
        <p class="m-0 text-sm text-subtle">Isi bagian di bawah hanya jika ingin mengganti password.</p>

        <x-ui.field label="Password saat ini" name="current_password">
          <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                 class="form-control @error('current_password') is-invalid @enderror" />
        </x-ui.field>
        <x-ui.field label="Password baru" name="password" hint="Minimal 8 karakter, ada huruf dan angka.">
          <input type="password" id="password" name="password" autocomplete="new-password"
                 class="form-control @error('password') is-invalid @enderror" />
        </x-ui.field>
        <x-ui.field label="Ulangi password baru" name="password_confirmation">
          <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control" />
        </x-ui.field>

        <div class="pt-2"><button type="submit" class="btn btn-primary">Simpan</button></div>
      </div>
    </div>
  </form>
</x-layouts.admin>
