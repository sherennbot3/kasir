@php
  // Error validasi dari form bernama (kategori, satuan). Form produk menampilkan error per kolom.
  $bagErrors = collect($errors->getBags())->except('default')->flatMap(fn ($bag) => $bag->all())->unique()->values();
@endphp

@if (session('success'))
  <div class="mb-6 rounded-xl bg-success-lighter px-5 py-4 text-base text-success-darker" role="status">{{ session('success') }}</div>
@endif

@if (session('error'))
  <div class="mb-6 rounded-xl bg-danger-lighter px-5 py-4 text-base text-danger-darker" role="alert">{{ session('error') }}</div>
@endif

@if ($bagErrors->isNotEmpty())
  <div class="mb-6 rounded-xl bg-danger-lighter px-5 py-4 text-base text-danger-darker" role="alert">
    @foreach ($bagErrors as $message)
      <p class="m-0">{{ $message }}</p>
    @endforeach
  </div>
@endif
