@extends('layouts.panel')
@section('title', 'Pengguna')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Manajemen pengguna')
@section('content')
<form method="GET" x-data="autoFilter()" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
  <div class="md:col-span-7"><label class="label" for="q">Cari nama / email</label><input id="q" name="q" type="search" value="{{ request('q') }}" class="input" @input="go($root)"></div>
  <div class="md:col-span-3"><label class="label" for="role">Peran</label><select id="role" name="role" class="input" @change="$root.requestSubmit()"><option value="">Semua</option>@foreach(['admin'=>'Admin','campus_staff'=>'Staf kampus','student'=>'Mahasiswa'] as $k=>$v)<option value="{{ $k }}" @selected(request('role')==$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="flex items-end md:col-span-2"><a class="btn btn-ghost btn-sm w-full" href="{{ route('admin.pengguna') }}">Reset</a></div>
</form>
@if($users->isEmpty())<x-empty title="Pengguna tidak ditemukan."/>
@else<div class="card overflow-x-auto"><table class="ledger"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th></tr></thead><tbody>
@foreach($users as $u)<tr><td class="font-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td>
<td>@if($u->id === auth()->id()){{ $u->roleLabel() }} <span class="text-xs text-muted">(Anda)</span>@else
<form method="POST" action="{{ route('admin.pengguna.role', $u) }}" class="flex items-center gap-2" x-data="{ r: '{{ $u->role }}' }">@csrf @method('PUT')
<label class="sr-only" for="role{{ $u->id }}">Peran {{ $u->name }}</label>
<select id="role{{ $u->id }}" name="role" x-model="r" class="input py-1">@foreach(['admin'=>'Admin','campus_staff'=>'Staf kampus','student'=>'Mahasiswa'] as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select>
<button class="btn btn-ghost btn-sm" :disabled="r==='{{ $u->role }}'">Simpan</button></form>@endif</td>
<td class="whitespace-nowrap">{{ \App\Support\Fmt::date($u->created_at) }}</td></tr>@endforeach</tbody></table></div>
<div class="mt-4">{{ $users->links() }}</div>@endif
@endsection
