@extends('layouts.panel')
@section('title', 'Dasbor Mahasiswa')
@section('eyebrow', 'Mahasiswa')
@section('heading', 'Halo, '.explode(' ', auth()->user()->name)[0].'.')
@section('content')
<div class="grid gap-8 lg:grid-cols-3">
  <section class="card p-6 lg:col-span-2"><p class="meta">Potret transparansi</p>
    <div class="mt-3 grid gap-6 sm:grid-cols-3">
      <x-metric small label="Dialokasikan" :value="$overview['allocated']"/><x-metric small label="Terverifikasi" :value="$overview['verified']"/><x-metric small label="Realisasi" :value="$overview['realization']" format="pct"/></div>
    <ul class="mt-6 grid gap-3 sm:grid-cols-2">@foreach($sectors as $s)<li><a href="{{ route('sektor.show', $s) }}" class="flex items-center justify-between border-t border-line py-2 text-sm hover:text-copper"><span>{{ $s->sector_name }}</span><span class="num font-semibold">@pct($s->realization)</span></a></li>@endforeach</ul></section>
  <section class="card p-6"><p class="meta">Status ulasan saya</p>
    <dl class="mt-3 space-y-2 text-sm"><div class="flex justify-between"><dt>Menunggu moderasi</dt><dd class="num font-semibold text-pending">{{ $counts['pending'] }}</dd></div><div class="flex justify-between"><dt>Disetujui</dt><dd class="num font-semibold text-verified">{{ $counts['approved'] }}</dd></div><div class="flex justify-between"><dt>Ditolak</dt><dd class="num font-semibold text-rejected">{{ $counts['rejected'] }}</dd></div></dl>
    <a href="{{ route('student.ulasan') }}" class="btn btn-primary btn-sm mt-5">Tulis ulasan</a></section>
  <section class="lg:col-span-2"><p class="meta mb-2">Laporan terverifikasi terbaru</p>
    @forelse($recent as $r)<a href="{{ route('laporan.show', $r) }}" class="flex items-center justify-between gap-3 border-b border-line py-2.5 text-sm hover:text-copper"><span class="truncate"><b class="num">{{ $r->reference }}</b> · {{ $r->title }}</span><span class="num">@rupiah($r->amount)</span></a>
    @empty<x-empty title="Belum ada catatan pengeluaran terverifikasi."/>@endforelse
    <a href="{{ route('transparansi') }}" class="btn btn-ghost btn-sm mt-4">Buka penjelajah transparansi →</a></section>
  <section><p class="meta mb-2">Ulasan terakhir saya</p>
    @forelse($myReviews as $rv)<a href="{{ route('student.ulasan.show', $rv) }}" class="block border-b border-line py-2.5 text-sm hover:text-copper"><span class="font-semibold">{{ $rv->sector->sector_name }}</span> <x-stamp class="ml-1" :status="$rv->status"/><br><span class="text-muted">{{ \Illuminate\Support\Str::limit($rv->review_comment, 60) }}</span></a>
    @empty<p class="text-sm text-muted">Anda belum menulis ulasan.</p>@endforelse</section>
</div>
@endsection
