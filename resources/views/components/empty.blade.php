@props(['title', 'text' => null])
<div {{ $attributes->merge(['class' => 'card border-dashed p-10 text-center']) }}>
  <svg class="floaty mx-auto mb-3" width="56" height="64" viewBox="0 0 56 64" fill="none" aria-hidden="true"><path d="M6 60V28a22 22 0 0 1 44 0v32z" stroke="#B7D4C9" stroke-width="2" stroke-dasharray="4 5"/><path d="M6 46c8-6 14 6 22 0s14-6 22 0" stroke="#E9956E" stroke-width="2" stroke-linecap="round"/></svg>
  <p class="font-display text-3xl text-forest">{{ $title }}</p>
  @if($text)<p class="mx-auto mt-1 max-w-md text-sm text-muted">{{ $text }}</p>@endif
  {{ $slot }}
</div>
