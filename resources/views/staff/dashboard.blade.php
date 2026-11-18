@extends('layouts.panel')
@section('title', 'Dasbor Staf')
@section('eyebrow', 'Staf kampus')
@section('heading', 'Ruang kerja pengeluaran')
@section('content')
<div class="grid gap-6 border-y border-line py-6 sm:grid-cols-2 lg:grid-cols-5">
  <x-metric small label="Total pengajuan" :value="$stats['total']" format="int"/><x-metric small label="Menunggu" :value="$stats['pending']" format="int"/><x-metric small label="Terverifikasi" :value="$stats['verified']" format="int"/><x-metric small label="Ditolak" :value="$stats['rejected']" format="int"/><x-metric small label="Nominal diajukan" :value="$stats['amount']"/></div>
<div class="mt-8 grid gap-8 lg:grid-cols-3">
  <section class="lg:col-span-2"><div class="mb-2 flex items-center justify-between"><p class="meta">Pengajuan terbaru</p><a href="{{ route('staff.laporan.create') }}" class="btn btn-primary btn-sm">+ Buat laporan</a></div>
    @forelse($recent as $r)<a href="{{ route('staff.laporan.show', $r) }}" class="flex items-center justify-between gap-3 border-b border-line py-3 text-sm hover:bg-cream"><span class="truncate"><b class="num">{{ $r->reference }}</b> · {{ $r->title }}</span><x-stamp :status="$r->status"/></a>
    @empty<x-empty title="Belum ada pengajuan." text="Buat laporan pengeluaran pertama Anda."/>@endforelse</section>
  <section><p class="meta mb-2">Perlu perhatian</p>
    @forelse($rejected as $r)<a href="{{ route('staff.laporan.show', $r) }}" class="card block p-3 text-sm"><b>{{ $r->title }}</b><br><span class="text-rejected">{{ \Illuminate\Support\Str::limit($r->rejection_reason, 80) }}</span></a>
    @empty<p class="text-sm text-muted">Tidak ada laporan ditolak.</p>@endforelse</section>
</div>
@endsection
