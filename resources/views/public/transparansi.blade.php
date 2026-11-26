@extends('layouts.app')
@section('title', 'Transparansi')
@section('content')
<section class="px-3 pt-4">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2.5rem] bg-mist">
  <div class="dots absolute inset-0 opacity-50" aria-hidden="true"></div>
  <svg class="pointer-events-none absolute -bottom-8 right-6 hidden opacity-30 md:block" width="260" height="280" viewBox="0 0 240 260" fill="none" stroke="#1E7A73" stroke-width="1.3" aria-hidden="true"><path d="M10 260V120a110 110 0 0 1 220 0v140"/><path d="M50 260V125a70 70 0 0 1 140 0v135"/><path d="M90 260V130a30 30 0 0 1 60 0v130"/></svg>
  <div class="relative px-6 py-14 md:px-14">
<<<<<<< HEAD
    <p class="meta rv">Ringkasan keuangan</p>
    <h1 class="rv font-display mt-2 text-5xl text-forest md:text-7xl">Transparansi, dalam angka.</h1>
    <p class="mt-3 max-w-2xl text-ink/80">Gambaran utuh alokasi dan realisasi dana fasilitas kampus. Mau membaca tiap laporannya satu per satu? Buka arsip laporan.</p>
    <div class="mt-6 flex flex-wrap gap-3">
      <a href="{{ route('laporan.index') }}" class="btn btn-primary" data-magnet>Buka semua laporan <span class="arr">→</span></a>
      <a href="{{ route('sektor.index') }}" class="btn btn-ghost">Jelajahi sektor</a>
    </div>
=======
    <p class="meta rv">Arsip keuangan</p>
    <h1 class="rv font-display mt-2 text-5xl text-forest md:text-7xl">Explore the Financial Records.</h1>
    <p class="mt-3 max-w-2xl text-ink/80">Telusuri catatan pengeluaran terverifikasi dan ikuti alokasi anggaran fasilitas kampus.</p>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    <div class="mt-8 grid gap-6 border-t border-line pt-6 sm:grid-cols-2 lg:grid-cols-4">
      <x-metric label="Laporan terverifikasi" :value="$overview['verified_count']" format="int"/>
      <x-metric label="Total pengeluaran" :value="$overview['verified']"/>
      <x-metric label="Total alokasi" :value="$overview['allocated']"/>
      <div><p class="meta">Pembaruan terakhir</p><p class="num mt-1 text-xl font-semibold text-forest">{{ $overview['last_update'] ? \App\Support\Fmt::date(\Illuminate\Support\Carbon::parse($overview['last_update']), 'd M Y, H:i') : '—' }}</p><p class="text-sm text-muted">{{ $overview['sector_count'] }} sektor fasilitas</p></div>
    </div>
  </div>
  </div>
</section>

<<<<<<< HEAD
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
=======
<section class="mx-auto max-w-7xl px-4 py-10" x-data="{ d: null }" @keydown.escape.window="d=null">
  <form method="GET" action="{{ route('transparansi') }}" x-data="autoFilter()" class="card p-4" id="filters">
    <input type="hidden" name="view" value="{{ $view }}">
    <div class="grid gap-3 md:grid-cols-12">
      <div class="md:col-span-4"><label class="label" for="q">Cari judul, vendor, atau ID</label>
        <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="mis. komputer, FF-0001" class="input" @input="go($root)"></div>
      <div class="md:col-span-2"><label class="label" for="sector">Sektor</label>
        <select id="sector" name="sector" class="input" @change="$root.requestSubmit()"><option value="">Semua</option>
          @foreach($sectors as $s)<option value="{{ $s->id }}" @selected(request('sector') == $s->id)>{{ $s->sector_name }}</option>@endforeach</select></div>
      <div class="md:col-span-2"><label class="label" for="from">Dari</label><input id="from" type="date" name="from" value="{{ request('from') }}" class="input" @change="$root.requestSubmit()"></div>
      <div class="md:col-span-2"><label class="label" for="to">Sampai</label><input id="to" type="date" name="to" value="{{ request('to') }}" class="input" @change="$root.requestSubmit()"></div>
      <div class="md:col-span-2"><label class="label" for="sort">Urutkan</label>
        <select id="sort" name="sort" class="input" @change="$root.requestSubmit()">
          @foreach(['newest'=>'Terbaru','oldest'=>'Terlama','amount_desc'=>'Nominal tertinggi','amount_asc'=>'Nominal terendah'] as $k=>$v)<option value="{{ $k }}" @selected(request('sort','newest')==$k)>{{ $v }}</option>@endforeach</select></div>
      <div class="md:col-span-3"><label class="label" for="min">Nominal minimum (Rp)</label><input id="min" type="number" min="0" name="min" value="{{ request('min') }}" class="input" @input="go($root)"></div>
      <div class="md:col-span-3"><label class="label" for="max">Nominal maksimum (Rp)</label><input id="max" type="number" min="0" name="max" value="{{ request('max') }}" class="input" @input="go($root)"></div>
      <div class="flex items-end gap-2 md:col-span-6 md:justify-end">
        <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>
        <a class="btn btn-ghost btn-sm" href="{{ route('transparansi', ['view' => $view]) }}">Reset filter</a>
      </div>
    </div>
  </form>

  <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-sm" aria-label="Filter aktif">
      <span class="text-muted">{{ $reports->total() }} catatan</span>
      @foreach($chips as $key => $label)
        <a href="{{ route('transparansi', request()->except($key, 'page')) }}" class="rounded-2xl border border-forest px-2 py-0.5 text-xs text-forest hover:bg-forest hover:text-cream" title="Hapus filter">{{ $label }} ✕</a>
      @endforeach
    </div>
    <div class="inline-flex overflow-hidden rounded-full border border-forest text-sm" role="group" aria-label="Mode tampilan">
      <a href="{{ route('transparansi', array_merge(request()->query(), ['view' => 'ledger'])) }}" data-view="ledger" class="px-3 py-1.5 {{ $view === 'ledger' ? 'bg-forest text-cream' : 'text-forest' }}" @if($view==='ledger') aria-current="true" @endif>Ledger</a>
      <a href="{{ route('transparansi', array_merge(request()->query(), ['view' => 'record'])) }}" data-view="record" class="px-3 py-1.5 {{ $view === 'record' ? 'bg-forest text-cream' : 'text-forest' }}" @if($view==='record') aria-current="true" @endif>Record</a>
    </div>
  </div>

  <div class="mt-4">
  @if($reports->isEmpty())
    <x-empty title="{{ count($chips) ? 'Tidak ada hasil yang cocok.' : 'Belum ada catatan pengeluaran terverifikasi.' }}" text="{{ count($chips) ? 'Coba ubah atau hapus beberapa filter.' : 'Catatan muncul setelah auditor memverifikasi laporan.' }}">
      @if(count($chips))<a href="{{ route('transparansi') }}" class="btn btn-primary btn-sm mt-4">Reset filter</a>@endif</x-empty>
  @elseif($view === 'ledger')
    <div class="card overflow-x-auto"><table class="ledger">
      <thead><tr><th>Referensi</th><th>Deskripsi</th><th>Sektor</th><th>Vendor</th><th class="r">Nominal</th><th>Diverifikasi</th><th>Dokumen</th><th><span class="sr-only">Aksi</span></th></tr></thead>
      <tbody>@foreach($reports as $r)
        <tr><td class="num font-semibold">{{ $r->reference }}</td><td class="min-w-[14rem]">{{ $r->title }}</td><td>{{ $r->sector->sector_name }}</td><td>{{ $r->vendor_name }}</td>
          <td class="num r whitespace-nowrap">@rupiah($r->amount)</td><td class="whitespace-nowrap">{{ \App\Support\Fmt::date($r->verified_at) }}</td><td>{{ $r->hasDocument() ? 'Tersedia' : '—' }}</td>
          <td class="whitespace-nowrap"><button type="button" class="text-sm font-semibold text-forest underline" @click="d=@js($r->publicPayload())">Pratinjau</button> · <a class="text-sm font-semibold text-copper underline" href="{{ route('laporan.show', $r) }}">Buka</a></td></tr>
      @endforeach</tbody></table></div>
  @else
    <div class="grid gap-4 md:grid-cols-2">@foreach($reports as $r)
      <article class="card card-hover p-5"><div class="flex items-start justify-between gap-3"><p class="num text-xs font-bold text-muted">{{ $r->reference }} · {{ $r->sector->sector_name }}</p><x-stamp status="verified"/></div>
        <h3 class="font-display mt-2 text-2xl text-forest"><a href="{{ route('laporan.show', $r) }}">{{ $r->title }}</a></h3>
        <p class="mt-1 text-sm text-muted">{{ $r->vendor_name }} · {{ \App\Support\Fmt::date($r->verified_at) }}</p>
        <div class="mt-4 flex items-end justify-between"><p class="num text-2xl font-semibold text-copper">@rupiah($r->amount)</p>
          <button type="button" class="btn btn-ghost btn-sm" @click="d=@js($r->publicPayload())">Pratinjau</button></div></article>
    @endforeach</div>
  @endif
  </div>
  <div class="mt-6">{{ $reports->links() }}</div>
  @include('partials.drawer')
</section>
@push('scripts')
<script>
// Simpan mode tampilan terakhir (peningkatan progresif).
document.addEventListener('DOMContentLoaded', function () {
  try {
    var p = new URLSearchParams(location.search), saved = localStorage.getItem('ff-view');
    if (!p.has('view') && saved === 'record') { p.set('view', 'record'); location.replace(location.pathname + '?' + p.toString()); return; }
    document.querySelectorAll('[data-view]').forEach(function (a) { a.addEventListener('click', function () { localStorage.setItem('ff-view', a.dataset.view); }); });
  } catch (e) {}
});
</script>
@endpush
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
@endsection
