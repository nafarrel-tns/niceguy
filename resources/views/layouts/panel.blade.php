@extends('layouts.base')
@section('layout', 'panel')
@section('body')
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
    </main>
  </div>
</div>
@endsection
