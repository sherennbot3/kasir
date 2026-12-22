<x-layouts.kasir title="Profil & Password">
  <div class="mx-auto max-w-xl p-5">
    <h1 class="mb-1 text-2xl font-semibold text-gray-900">Profil &amp; password</h1>
    <p class="mb-6 text-sm text-gray-700">Ubah nama dan password akun Anda.</p>

    @if (session('success'))
      <div class="mb-5 rounded-xl bg-teal-100 px-5 py-4 text-sm text-teal-900" role="status">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="flex flex-col gap-5 rounded-xl border border-gray-200 bg-white p-5">
      @csrf
      @method('PUT')

      <div>
        <p class="mb-1 text-sm text-gray-700">Email</p>
        <p class="m-0 text-base text-gray-900">{{ auth()->user()->email }}</p>
      </div>

      @foreach ([
        ['name', 'Nama lengkap', 'text', 'name', old('name', auth()->user()->name), true, null],
        ['current_password', 'Password saat ini', 'password', 'current-password', '', false, null],
        ['password', 'Password baru', 'password', 'new-password', '', false, 'Minimal 8 karakter, ada huruf dan angka.'],
        ['password_confirmation', 'Ulangi password baru', 'password', 'new-password', '', false, null],
      ] as [$field, $label, $type, $autocomplete, $value, $required, $hint])
        <div>
          <label for="{{ $field }}" class="mb-1 block text-sm font-medium text-gray-900">{{ $label }}</label>
          <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ $value }}" autocomplete="{{ $autocomplete }}" @required($required)
                 class="h-11 w-full rounded-lg border px-3 text-sm text-gray-900 focus:border-teal-700 focus:outline-none {{ $errors->has($field) ? 'border-red-600' : 'border-gray-300' }}" />
          @if ($hint)<p class="mt-1 mb-0 text-xs text-gray-700">{{ $hint }}</p>@endif
          @error($field)<p class="mt-1 mb-0 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
        </div>
      @endforeach

      <p class="m-0 text-xs text-gray-700">Isi password hanya jika ingin menggantinya.</p>
      <div><button type="submit" class="min-h-11 rounded-lg bg-teal-700 px-6 text-sm font-semibold text-white hover:bg-teal-800">Simpan</button></div>
    </form>
  </div>
</x-layouts.kasir>
