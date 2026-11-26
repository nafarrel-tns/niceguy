@props(['name', 'size' => 20])
@php
  $file = resource_path('icons/'.preg_replace('/[^a-z0-9\-]/', '', $name).'.svg');
  $svg = is_file($file) ? file_get_contents($file) : '';
  $svg = preg_replace('/<!--.*?-->/s', '', $svg);
  $open = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0 '.e($attributes->get('class')).'">';
  $svg = preg_replace('/<svg[^>]*>/s', $open, $svg, 1);
@endphp
{!! $svg !!}
