@extends('layouts.panel')
@section('title', 'Profil')
@section('eyebrow', 'Akun')
@section('heading', 'Profil')
@section('content')
@php $prefix = ['admin'=>'admin','campus_staff'=>'staff','student'=>'student'][$user->role]; @endphp
<form method="POST" action="{{ route($prefix.'.profil.update') }}" class="card max-w-xl space-y-4 p-6" x-data="{busy:false}" @submit="busy=true">
  @csrf @method('PUT')
  <p class="meta">Peran: {{ $user->roleLabel() }}</p>
  @foreach([['name','Nama','text'],['email','Email','email']] as [$n,$l,$t])
  <div><label class="label" for="{{ $n }}">{{ $l }}</label><input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" value="{{ old($n, $user->$n) }}" class="input @error($n) err @enderror" required>@error($n)<p class="field-err">{{ $message }}</p>@enderror</div>
  @endforeach
  <hr class="border-line"><p class="text-sm text-muted">Kosongkan jika tidak ingin mengganti kata sandi.</p>
  @foreach([['current_password','Kata sandi saat ini'],['password','Kata sandi baru'],['password_confirmation','Konfirmasi kata sandi baru']] as [$n,$l])
  <div><label class="label" for="{{ $n }}">{{ $l }}</label><input id="{{ $n }}" name="{{ $n }}" type="password" class="input @error($n) err @enderror" autocomplete="off">@error($n)<p class="field-err">{{ $message }}</p>@enderror</div>
  @endforeach
  <button class="btn btn-primary" :disabled="busy">Simpan perubahan</button>
</form>
@endsection
