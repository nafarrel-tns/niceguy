@extends('layouts.base')
@section('title', 'Daftar')
@section('body')
<div class="grid min-h-screen lg:grid-cols-2">
  <aside class="relative hidden overflow-hidden bg-forest p-12 text-cream lg:flex lg:flex-col lg:justify-between">
    <div class="blueprint-dark absolute inset-0" aria-hidden="true"></div>
    <a href="{{ route('home') }}" class="relative font-display text-3xl">FundFlow</a>
    <p class="relative font-display text-6xl leading-tight">Suara mahasiswa adalah bagian dari <em class="text-copper">akuntabilitas</em>.</p>
    <p class="relative text-sm text-cream/60">Akun baru otomatis berperan sebagai mahasiswa.</p>
  </aside>
  <main id="main" class="flex items-center justify-center px-6 py-12">
    <form method="POST" action="{{ route('register') }}" class="w-full max-w-sm" x-data="{ busy:false }" @submit="busy=true">
      @csrf
      <h1 class="font-display text-5xl text-forest">Daftar</h1>
      <div class="mt-6 space-y-4">
        @foreach([['name','Nama lengkap','text','name'],['email','Email','email','email'],['password','Kata sandi (min. 8 karakter)','password','new-password'],['password_confirmation','Konfirmasi kata sandi','password','new-password']] as [$n,$l,$t,$a])
        <div><label class="label" for="{{ $n }}">{{ $l }}</label><input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" value="{{ $t==='password' ? '' : old($n) }}" autocomplete="{{ $a }}" class="input @error($n) err @enderror" required>@error($n)<p class="field-err" role="alert">{{ $message }}</p>@enderror</div>
        @endforeach
        <button type="submit" class="btn btn-primary w-full" :disabled="busy"><span x-text="busy ? 'Memproses…' : 'Buat akun'">Buat akun</span></button>
      </div>
      <p class="mt-6 text-sm text-muted">Sudah punya akun? <a class="font-semibold text-forest underline" href="{{ route('login') }}">Masuk</a></p>
    </form>
  </main>
</div>
@endsection
