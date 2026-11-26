@props(['label', 'value', 'format' => 'rupiah', 'note' => null, 'dark' => false, 'small' => false])
<div {{ $attributes }}>
  <p class="meta {{ $dark ? 'text-sage' : '' }}">{{ $label }}</p>
  <p class="num mt-1 font-semibold tracking-tight [overflow-wrap:anywhere] {{ $small ? 'text-2xl' : 'text-2xl sm:text-3xl' }} {{ $dark ? 'text-cream' : 'text-forest' }}" data-count="{{ $value }}" data-format="{{ $format }}">
    @if($format === 'rupiah') @rupiah($value) @elseif($format === 'pct') @pct($value) @else {{ number_format($value, 0, ',', '.') }} @endif
  </p>
  @if($note)<p class="mt-1 text-sm {{ $dark ? 'text-cream/60' : 'text-muted' }}">{{ $note }}</p>@endif
</div>
