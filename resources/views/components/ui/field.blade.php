@props(['label', 'name', 'hint' => null])
<div class="form-field">
  <label for="{{ $name }}" class="form-label text-muted">{{ $label }}</label>
  {{ $slot }}
  @if ($hint)
    <p class="mt-1 mb-0 text-xs text-subtle">{{ $hint }}</p>
  @endif
  @error($name)
    <p class="mt-2 mb-0 text-sm text-danger" role="alert">{{ $message }}</p>
  @enderror
</div>
