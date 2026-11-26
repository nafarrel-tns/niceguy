@props(['status'])
@php
  $map = ['verified' => ['VERIFIED', '✓'], 'approved' => ['APPROVED', '✓'], 'pending' => ['PENDING REVIEW', '…'], 'rejected' => ['REJECTED', '✕']];
  [$label, $glyph] = $map[$status] ?? [strtoupper($status), '•'];
@endphp
<span {{ $attributes->merge(['class' => 'stamp stamp-'.$status]) }}><span aria-hidden="true">{{ $glyph }}</span>{{ $label }}</span>
