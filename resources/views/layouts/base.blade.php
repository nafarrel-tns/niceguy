<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<<<<<<< HEAD
<meta name="theme-color" content="#0F3D3E">
<title>@yield('title', 'FundFlow') — FundFlow</title>
<meta name="description" content="@yield('description', 'Transparansi alokasi dan realisasi dana fasilitas kampus. Setiap rupiah punya catatan.')">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpath d='M4 30V14a12 12 0 0 1 24 0v16z' fill='%230F3D3E'/%3E%3Cpath d='M4 30v-6c4-3 7 3 12 0s8-3 12 0v6z' fill='%23E9956E'/%3E%3C/svg%3E">
<link rel="preload" href="{{ asset('fonts/manrope-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/instrument-serif-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script>
document.documentElement.classList.add('js');
try{if(!sessionStorage.getItem('ff-intro')&&!matchMedia('(prefers-reduced-motion: reduce)').matches&&location.pathname==='/'){document.documentElement.classList.add('intro');sessionStorage.setItem('ff-intro','1')}}catch(e){}
</script>
<noscript><style>.rv,.split>span,[data-pop],.arch-rise,.liquid{opacity:1!important;transform:none!important;clip-path:none!important}</style></noscript>
<script defer src="{{ asset('vendor/gsap.min.js') }}"></script>
<script defer src="{{ asset('vendor/ScrollTrigger.min.js') }}"></script>
<script defer src="{{ asset('vendor/chart.umd.js') }}"></script>
<script defer src="{{ asset('js/fundflow.js') }}"></script>
<script defer src="{{ asset('vendor/alpine.min.js') }}"></script>
@stack('head')
</head>
<body class="font-sans antialiased" data-layout="@yield('layout', 'public')">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[200] focus:rounded-full focus:bg-cream focus:px-4 focus:py-2">Lewati ke konten</a>
<div id="ff-loader" aria-hidden="true">
  <svg width="86" height="100" viewBox="0 0 86 100" fill="none" stroke="#E9956E" stroke-width="2.5" stroke-linecap="round"><path pathLength="1" d="M6 96V43a37 37 0 0 1 74 0v53z"/><path pathLength="1" d="M6 78c12-9 20 9 37 0s24-9 37 0"/></svg>
  <div class="word font-display text-5xl">FundFlow</div>
</div>

@yield('body')

=======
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
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
@php
  $flash = collect([['success', session('success')], ['error', session('error')], ['info', session('info')]])
    ->filter(fn ($f) => $f[1])->map(fn ($f) => ['type' => $f[0], 'msg' => $f[1]])->values();
  if ($errors->any() && ! session('error')) { $flash->push(['type' => 'error', 'msg' => 'Terdapat isian yang perlu diperbaiki.']); }
@endphp
<<<<<<< HEAD
<div x-data="toasts(@js($flash))" class="fixed bottom-5 right-5 z-[150] flex w-[min(92vw,23rem)] flex-col gap-2" role="status" aria-live="polite">
  <template x-for="t in items" :key="t.id">
    <div x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="translate-y-6 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100" x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0 translate-x-8"
         class="flex items-start gap-3 rounded-2xl border border-line bg-cream p-4 text-sm shadow-lift">
      <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full" :class="{'bg-verified': t.type==='success','bg-rejected': t.type==='error','bg-info': t.type==='info','bg-pending': t.type==='warning'}"></span>
      <span class="flex-1"><b class="mr-1" x-text="{success:'Berhasil.',error:'Gagal.',info:'Info.',warning:'Perhatian.'}[t.type]"></b><span x-text="t.msg"></span></span>
      <button type="button" class="text-muted hover:text-ink" @click="remove(t.id)" aria-label="Tutup notifikasi"><x-icon name="x" :size="16"/></button>
    </div>
=======
<div x-data="toasts(@js($flash))" class="dev-toast-area" role="status" aria-live="polite">
  <template x-for="t in items" :key="t.id">
    <div class="dev-toast"><b x-text="{success:'Berhasil',error:'Gagal',info:'Info',warning:'Perhatian'}[t.type]"></b><span x-text="t.msg"></span><button type="button" @click="remove(t.id)">Tutup</button></div>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  </template>
</div>
@stack('scripts')
</body>
</html>
