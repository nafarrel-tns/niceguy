@extends('layouts.panel')
@section('title', 'Ringkasan Admin')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Ringkasan pengembangan')
@section('content')
<div class="mb-6 rounded-lg border border-dashed border-line bg-cream/60 p-4">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <p class="text-xs font-semibold uppercase tracking-wide text-muted">FundFlow · Checkpoint pengembangan</p>
    <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-forest">Tahap implementasi awal</span>
  </div>
  <p class="mt-1 text-sm text-muted">Mockup awal mulai dihubungkan dengan database. Saat ini admin dapat melihat ringkasan data dan meninjau detail laporan yang masuk. Proses verifikasi dan pengelolaan data lanjutan belum diaktifkan.</p>
</div>

<div class="grid gap-4 border-y border-line py-6 sm:grid-cols-2 lg:grid-cols-4">
  <x-metric small label="Total alokasi" :value="$overview['allocated']"/>
  <x-metric small label="Realisasi terverifikasi" :value="$overview['verified']"/>
  <x-metric small label="Laporan masuk" :value="$overview['pending_count']" format="int"/>
  <x-metric small label="Pengguna terdaftar" :value="$users" format="int"/>
</div>

<section class="mt-8">
  <div class="mb-3 flex items-center justify-between gap-3">
    <div><p class="meta">Laporan terbaru</p><p class="text-sm text-muted">Data sudah dibaca dari database aplikasi.</p></div>
    <a class="text-sm font-semibold text-forest underline" href="{{ route('admin.verifikasi.index') }}">Lihat semua →</a>
  </div>
  @forelse($queue as $r)
    <a href="{{ route('admin.verifikasi.show', $r) }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-line py-4 text-sm hover:bg-cream">
      <span class="min-w-0"><b class="num">{{ $r->reference }}</b> · {{ $r->title }} <span class="text-muted">({{ $r->user->name }})</span></span>
      <span class="flex items-center gap-3"><span class="num">@rupiah($r->amount)</span><x-stamp :status="$r->status"/></span>
    </a>
  @empty
    <x-empty title="Belum ada laporan masuk."/>
  @endforelse
</section>

<div class="mt-8 rounded-2xl border border-line p-5">
  <p class="meta">Pekerjaan berikutnya</p>
  <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-muted">
    <li>Mengaktifkan proses persetujuan dan penolakan laporan.</li>
    <li>Menyelesaikan pengelolaan sektor dan data pengguna.</li>
    <li>Membangun moderasi ulasan.</li>
    <li>Melengkapi pengujian dan penyempurnaan antarmuka.</li>
  </ul>
</div>
@endsection
