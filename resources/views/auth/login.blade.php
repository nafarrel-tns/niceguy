@extends('layouts.base')
@section('title', 'Masuk')
@section('body')
<div class="grid min-h-screen lg:grid-cols-2">
  <aside class="relative hidden overflow-hidden bg-deep p-12 text-cream lg:flex lg:flex-col lg:justify-between">
    <div class="blueprint-dark absolute inset-0" aria-hidden="true"></div>
    <a href="{{ route('home') }}" class="relative font-display text-3xl">FundFlow</a>
    <div class="relative"><p class="meta text-sage">SDG 16.6</p><p class="font-display mt-3 text-6xl leading-tight">See Where It Goes.<br><em class="text-copper">Know What It Builds.</em></p></div>
    <p class="relative text-sm text-cream/60">Setiap alokasi dapat ditelusuri. Setiap pengeluaran punya bukti.</p>
  </aside>
  <main id="main" class="flex items-center justify-center px-6 py-12">
    <form method="POST" action="{{ route('login') }}" class="w-full max-w-sm" x-data="{ show:false, busy:false }" @submit="busy=true">
      @csrf
      <a href="{{ route('home') }}" class="font-display text-2xl text-forest lg:hidden">FundFlow</a>
      <h1 class="font-display mt-4 text-5xl text-forest">Masuk</h1>
      <p class="mt-1 text-sm text-muted">Gunakan akun mahasiswa, staf, atau admin.</p>
      <div class="mt-6 space-y-4">
        <div><label class="label" for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" class="input @error('email') err @enderror" required autofocus autocomplete="email">@error('email')<p class="field-err" role="alert">{{ $message }}</p>@enderror</div>
        <div><label class="label" for="password">Kata sandi</label>
          <div class="relative"><input id="password" name="password" :type="show ? 'text' : 'password'" class="input pr-16" required autocomplete="current-password">
            <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-bold text-forest" @click="show=!show" x-text="show ? 'Sembunyikan' : 'Tampilkan'"></button></div></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="accent-forest"> Ingat saya</label>
        <button type="submit" class="btn btn-primary w-full" :disabled="busy"><span x-text="busy ? 'Memproses…' : 'Masuk'">Masuk</span></button>
      </div>
      <p class="mt-6 text-sm text-muted">Belum punya akun? <a class="font-semibold text-forest underline" href="{{ route('register') }}">Daftar sebagai mahasiswa</a></p>
    </form>
  </main>
</div>
@endsection
