@extends('layouts.app')
@section('title', 'Transparansi')
@section('content')
<section class="px-3 pt-4">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2.5rem] bg-mist">
  <div class="dots absolute inset-0 opacity-50" aria-hidden="true"></div>
  <svg class="pointer-events-none absolute -bottom-8 right-6 hidden opacity-30 md:block" width="260" height="280" viewBox="0 0 240 260" fill="none" stroke="#1E7A73" stroke-width="1.3" aria-hidden="true"><path d="M10 260V120a110 110 0 0 1 220 0v140"/><path d="M50 260V125a70 70 0 0 1 140 0v135"/><path d="M90 260V130a30 30 0 0 1 60 0v130"/></svg>
  <div class="relative px-6 py-14 md:px-14">
    <p class="meta rv">Ringkasan keuangan</p>
    <h1 class="rv font-display mt-2 text-5xl text-forest md:text-7xl">Transparansi, dalam angka.</h1>
    <p class="mt-3 max-w-2xl text-ink/80">Gambaran utuh alokasi dan realisasi dana fasilitas kampus. Mau membaca tiap laporannya satu per satu? Buka arsip laporan.</p>
    <div class="mt-6 flex flex-wrap gap-3">
      <a href="{{ route('laporan.index') }}" class="btn btn-primary" data-magnet>Buka semua laporan <span class="arr">→</span></a>
      <a href="{{ route('sektor.index') }}" class="btn btn-ghost">Jelajahi sektor</a>
    </div>
    <div class="mt-8 grid gap-6 border-t border-line pt-6 sm:grid-cols-2 lg:grid-cols-4">
      <x-metric label="Laporan terverifikasi" :value="$overview['verified_count']" format="int"/>
      <x-metric label="Total pengeluaran" :value="$overview['verified']"/>
      <x-metric label="Total alokasi" :value="$overview['allocated']"/>
      <div><p class="meta">Pembaruan terakhir</p><p class="num mt-1 text-xl font-semibold text-forest">{{ $overview['last_update'] ? \App\Support\Fmt::date(\Illuminate\Support\Carbon::parse($overview['last_update']), 'd M Y, H:i') : '—' }}</p><p class="text-sm text-muted">{{ $overview['sector_count'] }} sektor fasilitas</p></div>
    </div>
  </div>
  </div>
</section>

{{-- Realisasi keseluruhan + alur verifikasi --}}
<section class="mx-auto max-w-7xl px-4 pt-10">
  <div class="grid gap-4 lg:grid-cols-3">
    <div class="card p-6 lg:col-span-2">
      <p class="meta">Realisasi anggaran</p>
      <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <p class="font-display text-6xl text-forest">@pct($overview['realization'])</p>
        <p class="text-sm text-muted">dari total alokasi sudah terealisasi dan terverifikasi</p>
      </div>
      <div class="bar-track mt-4"><div class="bar-fill" data-bar="{{ min(100, $overview['realization']) }}" style="width:{{ min(100, $overview['realization']) }}%"></div></div>
      <div class="mt-6 grid gap-4 border-t border-line pt-4 sm:grid-cols-3">
        <div><p class="meta">Teralokasi</p><p class="num mt-1 text-lg font-semibold text-forest">@rupiah($overview['allocated'])</p></div>
        <div><p class="meta">Terverifikasi</p><p class="num mt-1 text-lg font-semibold text-verified">@rupiah($overview['verified'])</p></div>
        <div><p class="meta">Sisa anggaran</p><p class="num mt-1 text-lg font-semibold text-copper">@rupiah($overview['remaining'])</p></div>
      </div>
    </div>
    <div class="card p-6">
      <p class="meta">Alur verifikasi</p>
      <p class="mt-2 text-sm text-muted">Hanya laporan berstatus verified yang tampil di publik.</p>
      <ul class="mt-4 divide-y divide-line text-sm">
        <li class="flex items-center justify-between py-3"><x-stamp status="verified"/><b class="num text-lg text-forest">{{ number_format($overview['verified_count'], 0, ',', '.') }}</b></li>
        <li class="flex items-center justify-between py-3"><x-stamp status="pending"/><b class="num text-lg text-forest">{{ number_format($overview['pending_count'], 0, ',', '.') }}</b></li>
        <li class="flex items-center justify-between py-3"><x-stamp status="rejected"/><b class="num text-lg text-forest">{{ number_format($overview['rejected_count'], 0, ',', '.') }}</b></li>
      </ul>
    </div>
  </div>
</section>

{{-- Per sektor --}}
<section class="mx-auto max-w-7xl px-4 pt-14">
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div><p class="meta">Per sektor</p><h2 class="font-display mt-1 text-4xl text-forest md:text-6xl">Ke mana dananya mengalir.</h2></div>
    <a href="{{ route('sektor.index') }}" class="btn btn-ghost btn-sm">Semua sektor <span class="arr">→</span></a>
  </div>
  <div class="mt-6 divide-y divide-line border-y border-line">
    @forelse($sectors as $s)
    <a href="{{ route('sektor.show', $s) }}" class="group grid items-center gap-4 py-5 transition-colors hover:bg-cream md:grid-cols-12 md:px-4">
      <p class="num text-sm font-bold text-muted md:col-span-1">0{{ $loop->iteration }}</p>
      <h3 class="font-display text-3xl text-forest group-hover:text-copper md:col-span-4">{{ $s->sector_name }}</h3>
      <div class="md:col-span-5"><div class="bar-track"><div class="bar-fill" data-bar="{{ min(100, $s->realization) }}" style="width:{{ min(100, $s->realization) }}%"></div></div>
        <p class="mt-1 text-xs text-muted"><span class="num">@rupiah($s->verified)</span> dari <span class="num">@rupiah($s->total_allocated_budget)</span></p></div>
      <p class="text-sm md:col-span-2 md:text-right"><b class="num text-forest">@pct($s->realization)</b><br><span class="text-muted">{{ $s->verified_count }} laporan</span></p>
    </a>
    @empty <div class="py-8"><x-empty title="Belum ada sektor." text="Sektor fasilitas muncul setelah admin menambahkannya."/></div>@endforelse
  </div>
</section>

{{-- Sorotan laporan --}}
<section class="mx-auto max-w-7xl px-4 pt-14">
  <div class="grid gap-6 lg:grid-cols-2">
    <div class="card p-6">
      <p class="meta">Pengeluaran terbesar</p>
      @forelse($biggest as $r)
        <a href="{{ route('laporan.show', $r) }}" class="flex items-center justify-between gap-3 border-b border-line py-3 text-sm hover:text-copper"><span class="truncate"><b class="num">{{ $r->reference }}</b> · {{ $r->title }}<span class="block text-xs text-muted">{{ $r->sector->sector_name }}</span></span><span class="num shrink-0 font-semibold">@rupiah($r->amount)</span></a>
      @empty <p class="mt-3 text-sm text-muted">Belum ada catatan terverifikasi.</p>@endforelse
    </div>
    <div class="card p-6">
      <p class="meta">Baru diverifikasi</p>
      @forelse($recent as $r)
        <a href="{{ route('laporan.show', $r) }}" class="flex items-center justify-between gap-3 border-b border-line py-3 text-sm hover:text-copper"><span class="truncate"><b class="num">{{ $r->reference }}</b> · {{ $r->title }}<span class="block text-xs text-muted">{{ \App\Support\Fmt::date($r->verified_at) }}</span></span><span class="num shrink-0 font-semibold">@rupiah($r->amount)</span></a>
      @empty <p class="mt-3 text-sm text-muted">Belum ada catatan terverifikasi.</p>@endforelse
    </div>
  </div>
</section>

<section class="mx-auto max-w-7xl px-4 pt-14">
  <div class="relative overflow-hidden rounded-[2.5rem] bg-forest px-6 py-12 text-cream md:px-14">
    <div class="dots-light absolute inset-0" aria-hidden="true"></div>
    <div class="relative flex flex-wrap items-center justify-between gap-6">
      <div><p class="meta text-sage">Arsip laporan</p><h2 class="font-display mt-1 text-4xl md:text-6xl">Ingin lihat buktinya?</h2><p class="mt-2 max-w-xl text-cream/70">Cari berdasarkan judul, vendor, sektor, tanggal, atau nominal, lalu buka dokumen pendukungnya.</p></div>
      <a href="{{ route('laporan.index') }}" class="btn btn-copper px-8 py-4 text-[15px]" data-magnet>Buka semua laporan <span class="arr">→</span></a>
    </div>
  </div>
</section>
@endsection
