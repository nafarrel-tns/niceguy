<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#24483e">
<title>@yield('title', 'FundFlow') — FundFlow</title>
<meta name="description" content="@yield('description', 'Platform transparansi alokasi dan realisasi dana fasilitas kampus.')">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script defer src="{{ asset('vendor/chart.umd.js') }}"></script>
<script defer src="{{ asset('vendor/alpine.min.js') }}"></script>
<script defer src="{{ asset('js/fundflow.js') }}"></script>
@stack('head')
</head>
<body class="font-sans antialiased" data-layout="@yield('layout', 'public')">
<a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten</a>
@yield('body')
@php
  $flash = collect([['success', session('success')], ['error', session('error')], ['info', session('info')]])
    ->filter(fn ($f) => $f[1])->map(fn ($f) => ['type' => $f[0], 'msg' => $f[1]])->values();
  if ($errors->any() && ! session('error')) { $flash->push(['type' => 'error', 'msg' => 'Terdapat isian yang perlu diperbaiki.']); }
@endphp
<div x-data="toasts(@js($flash))" class="dev-toast-area" role="status" aria-live="polite">
  <template x-for="t in items" :key="t.id">
    <div class="dev-toast"><b x-text="{success:'Berhasil',error:'Gagal',info:'Info',warning:'Perhatian'}[t.type]"></b><span x-text="t.msg"></span><button type="button" @click="remove(t.id)">Tutup</button></div>
  </template>
</div>
@stack('scripts')
</body>
</html>
