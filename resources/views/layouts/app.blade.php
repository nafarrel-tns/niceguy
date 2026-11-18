@extends('layouts.base')
@section('body')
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
  </div>
</footer>
@endsection
