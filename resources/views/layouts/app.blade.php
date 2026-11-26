@extends('layouts.base')
@section('body')
<<<<<<< HEAD
@php $navItems = [['Transparansi','transparansi','transparansi'],['Sektor','sektor.index','sektor*'],['Laporan','laporan.index','laporan*'],['Tentang','tentang','tentang']]; @endphp

{{-- Ticker data terverifikasi --}}
<div class="bg-deep text-cream">
  <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-2 text-xs">
    <span class="flex shrink-0 items-center gap-2 font-bold uppercase tracking-widest text-butter"><span class="pulse-dot inline-block h-2 w-2 rounded-full bg-copper"></span>Terbaru</span>
    <div class="marquee min-w-0 flex-1" aria-label="Catatan pengeluaran terverifikasi terbaru">
      @if(($ticker ?? collect())->isNotEmpty())
        <div class="marquee-track">
          @foreach([1,2] as $dup)
            @foreach($ticker as $t)
              <a href="{{ route('laporan.show', $t) }}" @if($dup===2) tabindex="-1" aria-hidden="true" @endif class="inline-flex items-center gap-2 hover:text-butter"><b class="num">{{ $t->reference }}</b> {{ $t->title }} <span class="text-sage">· {{ $t->sector->sector_name }} ·</span> <span class="num">@rupiah($t->amount)</span> <span class="text-copper">✦</span></a>
            @endforeach
          @endforeach
        </div>
      @else
        <span class="text-sage">Transparansi dimulai dari keterlihatan. Jelajahi FundFlow.</span>
      @endif
    </div>
    <a href="{{ route('laporan.index') }}" class="hidden shrink-0 underline-offset-4 hover:underline sm:inline">Buka arsip laporan →</a>
  </div>
</div>

<header x-data="{open:false, solid:false}" @scroll.window.passive="solid = window.scrollY > 20" class="sticky top-0 z-40 px-3 pt-3">
  <div class="mx-auto flex max-w-6xl items-center justify-between rounded-full border border-line/80 bg-cream/80 px-3 backdrop-blur-xl transition-all duration-500 sm:px-4"
       :class="solid ? 'py-1.5 shadow-lift' : 'py-2.5 shadow-soft'">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 pl-1" aria-label="FundFlow beranda">
      <svg width="30" height="34" viewBox="0 0 30 34" aria-hidden="true"><path d="M2 32V15a13 13 0 0 1 26 0v17z" fill="#0F3D3E"/><path d="M2 26c5-4 8 3 13 0s8-3 13 0v6H2z" fill="#E9956E"/></svg>
      <span class="font-display text-[1.65rem] leading-none text-forest">FundFlow</span>
    </a>
    <nav class="pill-nav hidden md:flex" data-nav aria-label="Navigasi utama">
      <span data-ind aria-hidden="true"></span>
      @foreach($navItems as [$label,$route,$pattern])
        <a href="{{ route($route) }}" class="{{ request()->is($pattern) ? 'active' : '' }}" @if(request()->is($pattern)) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>
    <div class="hidden items-center gap-3 md:flex">
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dasbor <span class="arr">→</span></a>
      @else
        <a href="{{ route('login') }}" class="nav-link">Masuk</a>
        <a href="{{ route('transparansi') }}" class="btn btn-primary btn-sm" data-magnet>Explore FundFlow <span class="arr">→</span></a>
      @endauth
    </div>
    <button class="rounded-full p-2 hover:bg-mist md:hidden" @click="open=true" aria-label="Buka menu" :aria-expanded="open"><x-icon name="menu"/></button>
  </div>

  <div x-cloak x-show="open" x-transition.opacity.duration.300ms class="fixed inset-0 z-50 bg-deep/70 backdrop-blur-sm md:hidden" @click="open=false" @keydown.escape.window="open=false"></div>
  <aside x-cloak x-show="open" x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
         class="fixed bottom-3 right-3 top-3 z-50 flex w-[19rem] flex-col gap-5 rounded-[2rem] bg-forest p-7 text-cream md:hidden" aria-label="Menu seluler">
    <button class="self-end rounded-full p-1 hover:bg-cream/10" @click="open=false" aria-label="Tutup menu"><x-icon name="x"/></button>
    @foreach($navItems as [$label,$route])<a href="{{ route($route) }}" class="font-display text-4xl transition-transform hover:translate-x-2" x-show="open" x-transition:enter="transition duration-700 delay-[{{ 150 + $loop->index * 80 }}ms]" x-transition:enter-start="translate-x-8 opacity-0" x-transition:enter-end="translate-x-0 opacity-100">{{ $label }}</a>@endforeach
    <div class="mt-auto flex flex-col gap-2">
      @auth <a href="{{ route('dashboard') }}" class="btn btn-light">Dasbor</a>
      @else <a href="{{ route('login') }}" class="btn btn-light">Masuk</a><a href="{{ route('register') }}" class="btn btn-copper">Daftar</a> @endauth
    </div>
  </aside>
</header>

<main id="main">@yield('content')</main>

<footer class="relative mt-28 text-cream">
  <svg class="absolute -top-[59px] left-0 w-full" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" height="60"><path d="M0 60V28C180 -6 360 -6 540 24s360 34 540 6 260-26 360-14v36z" fill="#0A2A2C"/></svg>
  <div class="relative overflow-hidden bg-deep">
    <div class="dots-light absolute inset-0" aria-hidden="true"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 pb-6 pt-14 md:grid-cols-12">
      <div class="md:col-span-5">
        <p class="font-display text-4xl">FundFlow</p>
        <p class="mt-2 text-butter">See Where It Goes. Know What It Builds.</p>
        <p class="mt-4 max-w-md text-sm text-cream/70">Platform transparansi keuangan kampus yang menghubungkan alokasi, pengeluaran, bukti dokumen, verifikasi, dan ulasan mahasiswa.</p>
      </div>
      <nav class="md:col-span-3" aria-label="Navigasi footer"><p class="meta text-sage">Jelajahi</p>
        <ul class="mt-3 space-y-2 text-sm">@foreach($navItems as [$label,$route])<li><a class="transition-colors hover:text-butter" href="{{ route($route) }}">{{ $label }}</a></li>@endforeach<li><a class="transition-colors hover:text-butter" href="{{ route('login') }}">Masuk</a></li></ul></nav>
      <div class="md:col-span-4"><p class="meta text-sage">SDG 16.6</p>
        <p class="mt-3 text-sm text-cream/70">Institusi yang efektif, akuntabel, dan transparan.</p>
        <p class="mt-4 text-sm text-cream/70">Tim: Nafarrel, Salomo, Rasyid.</p></div>
    </div>
    <p class="font-display relative select-none whitespace-nowrap text-center text-[22vw] leading-[.8] text-transparent md:text-[15rem]" style="-webkit-text-stroke:1.5px rgba(183,212,201,.28)" aria-hidden="true">FundFlow</p>
    <div class="relative border-t border-cream/10 px-4 py-4 text-center text-xs text-cream/50">© {{ date('Y') }} FundFlow. Data pada situs ini adalah data demonstrasi, bukan pengungkapan keuangan resmi universitas.</div>
=======
@php $navItems = [['Beranda','home'],['Transparansi','transparansi'],['Sektor','sektor.index'],['Laporan','laporan.index'],['Tentang','tentang']]; @endphp
<div class="dev-topline">FundFlow <span>·</span> Sistem informasi transparansi keuangan kampus <span class="dev-topline-right">PROJECT DEVELOPMENT VERSION</span></div>
<header class="dev-header">
  <a href="{{ route('home') }}" class="dev-brand"><span class="dev-brand-mark">F</span><span>FundFlow<small>Campus finance transparency</small></span></a>
  <nav class="dev-nav">
    @foreach($navItems as [$label,$route])
      <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
  </nav>
  <div class="dev-header-actions">
    @auth
      <a href="{{ route('dashboard') }}" class="dev-button dev-button-small">Dashboard</a>
    @else
      <a href="{{ route('login') }}" class="dev-login">Masuk</a>
      <a href="{{ route('login') }}" class="dev-button dev-button-small">Mulai</a>
    @endauth
  </div>
  <button class="dev-mobile-toggle" type="button" onclick="document.body.classList.toggle('dev-menu-open')">Menu</button>
</header>
<nav class="dev-mobile-nav">
  @foreach($navItems as [$label,$route])<a href="{{ route($route) }}">{{ $label }}</a>@endforeach
  @auth<a href="{{ route('dashboard') }}">Dashboard</a>@else<a href="{{ route('login') }}">Masuk</a>@endauth
</nav>
<main id="main">@yield('content')</main>
<footer class="dev-footer">
  <div class="dev-wrap dev-footer-grid">
    <div><div class="dev-brand dev-brand-footer"><span class="dev-brand-mark">F</span><span>FundFlow<small>Campus finance transparency</small></span></div><p>Platform demonstrasi untuk pencatatan, pemeriksaan, dan publikasi laporan pengeluaran fasilitas kampus.</p></div>
    <div><b>Menu</b><a href="{{ route('transparansi') }}">Transparansi</a><a href="{{ route('sektor.index') }}">Sektor fasilitas</a><a href="{{ route('laporan.index') }}">Laporan</a></div>
    <div><b>Informasi proyek</b><span>Versi pengembangan</span><span>Data demonstrasi</span><span>© {{ date('Y') }} FundFlow</span></div>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  </div>
</footer>
@endsection
