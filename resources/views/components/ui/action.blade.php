@props(['variant' => 'primary', 'href' => null])
@php
  $classes = 'inline-flex min-h-9 cursor-pointer items-center rounded-lg px-3 text-sm font-medium no-underline '
    . ($variant === 'danger' ? 'text-danger hover:bg-danger-lighter' : 'text-primary hover:bg-primary-lighter');
@endphp
@if ($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
  <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
