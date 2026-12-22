<x-layouts.auth
  title="Masuk"
  panel-title="Selamat datang kembali"
  panel-text="Kelola produk, stok, dan penjualan toko Anda dari satu tempat."
>
  <h1 class="mb-2 text-[2rem] leading-tight font-semibold text-muted">Masuk</h1>
  <p class="mb-8 text-lg text-subtle">Silakan masuk dengan akun Anda.</p>

  <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
    @csrf

    <div class="form-field">
      <label for="email" class="form-label text-muted">Email</label>
      <input
        type="email" class="form-control" id="email" name="email"
        value="{{ old('email') }}" placeholder="nama@toko.com"
        autocomplete="username" autofocus required
      />
      @error('email')
        <p class="mt-2 mb-0 text-sm text-danger" role="alert">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-field">
      <label for="password" class="form-label text-muted">Password</label>
      <div class="input-group-icon">
        <input
          type="password" class="form-control" id="password" name="password"
          placeholder="Masukkan password" autocomplete="current-password" required
        />
        <button
          type="button"
          class="form-control-icon-end flex cursor-pointer text-subtle hover:text-muted"
          data-password-toggle="#password" aria-label="Tampilkan password"
        >
          <x-icons.eye size="20" class="stroke-[1.5] [[data-visible]_&]:hidden" />
          <x-icons.eye-off size="20" class="hidden stroke-[1.5] [[data-visible]_&]:block" />
        </button>
      </div>
      @error('password')
        <p class="mt-2 mb-0 text-sm text-danger" role="alert">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-check -ms-2.5">
      <label for="remember" class="form-check-input-wrapper">
        <input class="form-check-input" type="checkbox" id="remember" name="remember" />
      </label>
      <label for="remember" class="form-check-label text-muted">Ingat saya</label>
    </div>

    <button type="submit" class="btn btn-primary mt-2 w-full">Masuk</button>
  </form>
</x-layouts.auth>
