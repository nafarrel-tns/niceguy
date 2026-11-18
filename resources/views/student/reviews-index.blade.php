@extends('layouts.panel')
@section('title', 'Tulis Ulasan')
@section('eyebrow', 'Mahasiswa')
@section('heading', 'Pilih fasilitas untuk diulas')
@section('content')
<div class="divide-y divide-line border-y border-line">@foreach($sectors as $s)
<a href="{{ route('sektor.show', $s) }}#ulasan" class="flex items-center justify-between gap-4 py-5 hover:bg-cream md:px-3"><div><p class="font-display text-3xl text-forest">{{ $s->sector_name }}</p><p class="text-sm text-muted">{{ $s->description }}</p></div><span class="btn btn-ghost btn-sm shrink-0">Tulis ulasan →</span></a>@endforeach</div>
<p class="mt-4 text-sm text-muted">Ulasan Anda akan tampil publik setelah dimoderasi admin.</p>
@endsection
