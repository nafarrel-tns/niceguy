@extends('layouts.panel')
<<<<<<< HEAD
@section('title', 'Dasbor Admin')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Pengawasan keuangan')
@section('content')
<div class="grid gap-6 border-y border-line py-6 sm:grid-cols-2 lg:grid-cols-4">
  <x-metric small label="Total alokasi" :value="$overview['allocated']"/><x-metric small label="Terverifikasi" :value="$overview['verified']"/>
  <x-metric small label="Menunggu verifikasi" :value="$overview['pending_count']" format="int"/><x-metric small label="Laporan terverifikasi" :value="$overview['verified_count']" format="int"/>
  <x-metric small label="Laporan ditolak" :value="$overview['rejected_count']" format="int"/><x-metric small label="Pengguna terdaftar" :value="$users" format="int"/>
  <x-metric small label="Ulasan menunggu" :value="$pendingReviews" format="int"/><x-metric small label="Realisasi" :value="$overview['realization']" format="pct"/></div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
  <div class="card p-4"><p class="meta mb-2">Distribusi alokasi</p><div class="h-64"><canvas id="cAlloc" role="img" aria-label="Distribusi alokasi per sektor"></canvas></div></div>
  <div class="card p-4"><p class="meta mb-2">Realisasi terverifikasi per sektor</p><div class="h-64"><canvas id="cReal" role="img" aria-label="Alokasi dan terverifikasi per sektor"></canvas></div></div>
  <div class="card p-4"><p class="meta mb-2">Status verifikasi</p><div class="h-64"><canvas id="cStatus" role="img" aria-label="Distribusi status laporan"></canvas></div></div>
  <div class="card p-4"><p class="meta mb-2">Tren pengeluaran bulanan (terverifikasi)</p>
    @if($monthly->count() < 2)<p class="p-6 text-center text-sm text-muted">Data belum cukup untuk menampilkan tren (diperlukan minimal 2 bulan data terverifikasi).</p>@else<div class="h-64"><canvas id="cTrend" role="img" aria-label="Tren pengeluaran bulanan"></canvas></div>@endif</div>
</div>

<section class="mt-8"><div class="mb-2 flex justify-between"><p class="meta">Antrean tertua</p><a class="text-sm font-semibold text-forest underline" href="{{ route('admin.verifikasi.index', ['status'=>'pending']) }}">Semua →</a></div>
  @forelse($queue as $r)<a href="{{ route('admin.verifikasi.show', $r) }}" class="flex items-center justify-between gap-3 border-b border-line py-3 text-sm hover:bg-cream"><span class="truncate"><b class="num">{{ $r->reference }}</b> · {{ $r->title }} <span class="text-muted">({{ $r->user->name }})</span></span><span class="num">@rupiah($r->amount)</span></a>
  @empty<x-empty title="Tidak ada laporan menunggu verifikasi."/>@endforelse</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.Chart) return;
  var names = @json($sectors->pluck('sector_name')), alloc = @json($sectors->pluck('total_allocated_budget')), ver = @json($sectors->pluck('verified')),
      colors = ['#0F3D3E', '#B7D4C9', '#D2683F', '#4F7F95'];
  var rp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };
  var tick = function (v) { return v >= 1e9 ? (v / 1e9) + ' M' : (v / 1e6) + ' jt'; };
  new Chart(document.getElementById('cAlloc'), { type: 'doughnut', data: { labels: names, datasets: [{ data: alloc, backgroundColor: colors }] }, options: { maintainAspectRatio: false, plugins: { tooltip: { callbacks: { label: function (c) { return c.label + ': ' + rp(c.parsed); } } } } } });
  new Chart(document.getElementById('cReal'), { type: 'bar', data: { labels: names, datasets: [{ label: 'Alokasi', data: alloc, backgroundColor: '#B7D4C9' }, { label: 'Terverifikasi', data: ver, backgroundColor: '#2E8B67' }] }, options: { maintainAspectRatio: false, scales: { y: { ticks: { callback: tick } } }, plugins: { tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + rp(c.parsed.y); } } } } } });
  new Chart(document.getElementById('cStatus'), { type: 'doughnut', data: { labels: ['Terverifikasi', 'Menunggu', 'Ditolak'], datasets: [{ data: [{{ $overview['verified_count'] }}, {{ $overview['pending_count'] }}, {{ $overview['rejected_count'] }}], backgroundColor: ['#2E8B67', '#C98E22', '#C4514B'] }] }, options: { maintainAspectRatio: false } });
  var t = document.getElementById('cTrend');
  if (t) new Chart(t, { type: 'line', data: { labels: @json($monthly->keys()), datasets: [{ label: 'Terverifikasi', data: @json($monthly->values()), borderColor: '#0F3D3E', backgroundColor: 'rgba(15,61,62,.12)', fill: true, tension: .25 }] }, options: { maintainAspectRatio: false, scales: { y: { ticks: { callback: tick } } }, plugins: { tooltip: { callbacks: { label: function (c) { return rp(c.parsed.y); } } } } } });
});
</script>
@endpush
=======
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
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
@endsection
