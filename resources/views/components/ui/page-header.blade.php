@props(['title', 'subtitle' => null])
<div class="mt-6 mb-8 flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center md:mt-8">
  <div>
    <h2 class="mb-2 text-[1.75rem] leading-tight font-semibold text-muted sm:text-[2rem]">{{ $title }}</h2>
    @if ($subtitle)
      <p class="mb-0 text-base text-subtle sm:text-lg">{{ $subtitle }}</p>
    @endif
  </div>
  @isset($actions)
    <div class="flex flex-wrap gap-3">{{ $actions }}</div>
  @endisset
</div>
