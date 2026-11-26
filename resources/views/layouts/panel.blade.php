@extends('layouts.base')
@section('layout', 'panel')
@section('body')
<<<<<<< HEAD
<div x-data="{collapsed: localStorage.getItem('ff-side')==='1', drawer:false}" x-init="$watch('collapsed', v => localStorage.setItem('ff-side', v ? '1' : '0'))" class="min-h-screen md:flex">
  <div x-cloak x-show="drawer" x-transition.opacity class="fixed inset-0 z-40 bg-deep/60 backdrop-blur-sm md:hidden" @click="drawer=false" @keydown.escape.window="drawer=false"></div>
  <aside class="fixed bottom-3 left-3 top-3 z-50 flex w-64 -translate-x-[115%] flex-col overflow-hidden rounded-[2rem] bg-gradient-to-b from-forest to-deep p-4 text-cream transition-all duration-500 md:sticky md:top-3 md:h-[calc(100vh-1.5rem)] md:shrink-0 md:translate-x-0"
         :class="{'!translate-x-0': drawer, 'md:w-[4.75rem]': collapsed}" aria-label="Navigasi dasbor">
    <svg class="pointer-events-none absolute -bottom-6 -right-10 opacity-[.13]" width="240" height="260" viewBox="0 0 240 260" fill="none" stroke="#B7D4C9" stroke-width="1.5" aria-hidden="true"><path d="M10 260V120a110 110 0 0 1 220 0v140"/><path d="M50 260V125a70 70 0 0 1 140 0v135"/><path d="M90 260V130a30 30 0 0 1 60 0v130"/></svg>
    <div class="relative mb-6 flex items-center justify-between px-1">
      <a href="{{ route('home') }}" class="flex items-center gap-2" x-show="!collapsed || drawer"><svg width="26" height="30" viewBox="0 0 30 34" aria-hidden="true"><path d="M2 32V15a13 13 0 0 1 26 0v17z" fill="#FFFBF4"/><path d="M2 26c5-4 8 3 13 0s8-3 13 0v6H2z" fill="#E9956E"/></svg><span class="font-display text-2xl">FundFlow</span></a>
      <button class="hidden rounded-full p-2 hover:bg-cream/10 md:block" @click="collapsed=!collapsed" :aria-label="collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"><x-icon name="panel-left" :size="18"/></button>
      <button class="rounded-full p-2 hover:bg-cream/10 md:hidden" @click="drawer=false" aria-label="Tutup menu"><x-icon name="x" :size="18"/></button>
    </div>
    <nav class="relative flex flex-1 flex-col gap-1.5">@include('partials.menu-'.auth()->user()->role)</nav>
    <div class="relative mt-4 border-t border-cream/10 pt-4">
      <div class="mb-3 flex items-center gap-3 px-1" x-show="!collapsed || drawer">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-butter font-bold text-forest">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <p class="min-w-0 text-xs leading-tight"><b class="block truncate text-sm">{{ auth()->user()->name }}</b><span class="text-cream/60">{{ auth()->user()->roleLabel() }}</span></p>
      </div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="side-link w-full" type="submit"><x-icon name="log-out" :size="18"/><span x-show="!collapsed || drawer">Keluar</span></button></form>
    </div>
  </aside>
  <div class="min-w-0 flex-1 p-3 md:pl-1">
    <header class="flex items-center justify-between rounded-full border border-line bg-cream/80 px-3 py-2 backdrop-blur md:px-5">
      <div class="flex items-center gap-3"><button class="rounded-full p-2 hover:bg-mist md:hidden" @click="drawer=true" aria-label="Buka menu"><x-icon name="menu" :size="20"/></button>
        <p class="meta">@yield('eyebrow', 'Ruang kerja')</p></div>
      <a href="{{ route('transparansi') }}" class="btn btn-ghost btn-sm">Situs publik <span class="arr">→</span></a>
    </header>
    <main id="main" class="mx-auto max-w-7xl px-2 pb-10 pt-8 md:px-6">
      <h1 class="font-display text-4xl text-forest md:text-6xl">@yield('heading')</h1>
      <div class="mt-7">@yield('content')</div>
=======
<div class="dev-panel">
  <aside class="dev-sidebar">
    <a href="{{ route('home') }}" class="dev-brand dev-side-brand"><span class="dev-brand-mark">F</span><span>FundFlow<small>Workspace</small></span></a>
    <div class="dev-side-label">MENU UTAMA</div>
    <nav class="dev-side-nav">@include('partials.menu-'.auth()->user()->role)</nav>
    <div class="dev-side-account">
      <div class="dev-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
      <div><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->roleLabel() }}</small></div>
    </div>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="dev-logout" type="submit">Keluar dari akun</button></form>
  </aside>
  <div class="dev-panel-main">
    <header class="dev-panel-header">
      <div><span class="dev-kicker">@yield('eyebrow', 'RUANG KERJA')</span><div class="dev-panel-context">FundFlow / {{ auth()->user()->roleLabel() }}</div></div>
      <a href="{{ route('transparansi') }}" class="dev-button dev-button-small">Lihat situs publik</a>
    </header>
    <main id="main" class="dev-panel-content">
      <div class="dev-page-heading"><div><p class="dev-kicker">DASHBOARD</p><h1>@yield('heading')</h1></div><span class="dev-version">Development build</span></div>
      @yield('content')
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    </main>
  </div>
</div>
@endsection
