@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<section class="px-3 pt-4">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2.5rem] bg-mist">
  <div class="dots absolute inset-0 opacity-50" aria-hidden="true"></div>
  <svg class="pointer-events-none absolute -bottom-8 right-6 hidden opacity-30 md:block" width="260" height="280" viewBox="0 0 240 260" fill="none" stroke="#1E7A73" stroke-width="1.3" aria-hidden="true"><path d="M10 260V120a110 110 0 0 1 220 0v140"/><path d="M50 260V125a70 70 0 0 1 140 0v135"/><path d="M90 260V130a30 30 0 0 1 60 0v130"/></svg>
  <div class="relative px-6 py-14 md:px-14">
    <p class="meta rv">Arsip laporan</p>
    <h1 class="rv font-display mt-2 text-5xl text-forest md:text-7xl">Setiap laporan, tercatat.</h1>
    <p class="mt-3 max-w-2xl text-ink/80">Cari, saring, dan buka seluruh laporan pengeluaran yang sudah diverifikasi auditor, lengkap dengan bukti dokumennya.</p>
    <a href="{{ route('transparansi') }}" class="mt-5 inline-flex text-sm font-semibold text-forest hover:text-copper">← Lihat ringkasan transparansi</a>
    <div class="mt-8 grid gap-6 border-t border-line pt-6 sm:grid-cols-2 lg:grid-cols-4">
      <x-metric label="Laporan terverifikasi" :value="$overview['verified_count']" format="int"/>
      <x-metric label="Total pengeluaran" :value="$overview['verified']"/>
      <x-metric label="Total alokasi" :value="$overview['allocated']"/>
      <div><p class="meta">Pembaruan terakhir</p><p class="num mt-1 text-xl font-semibold text-forest">{{ $overview['last_update'] ? \App\Support\Fmt::date(\Illuminate\Support\Carbon::parse($overview['last_update']), 'd M Y, H:i') : '—' }}</p><p class="text-sm text-muted">{{ $overview['sector_count'] }} sektor fasilitas</p></div>
    </div>
  </div>
  </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-10" x-data="{ d: null }" @keydown.escape.window="d=null">
  <form method="GET" action="{{ route('laporan.index') }}" x-data="autoFilter()" class="card p-4" id="filters">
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
        <a class="btn btn-ghost btn-sm" href="{{ route('laporan.index', ['view' => $view]) }}">Reset filter</a>
      </div>
    </div>
  </form>

  <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-sm" aria-label="Filter aktif">
      <span class="text-muted">{{ $reports->total() }} catatan</span>
      @foreach($chips as $key => $label)
        <a href="{{ route('laporan.index', request()->except($key, 'page')) }}" class="rounded-2xl border border-forest px-2 py-0.5 text-xs text-forest hover:bg-forest hover:text-cream" title="Hapus filter">{{ $label }} ✕</a>
      @endforeach
    </div>
    <div class="inline-flex overflow-hidden rounded-full border border-forest text-sm" role="group" aria-label="Mode tampilan">
      <a href="{{ route('laporan.index', array_merge(request()->query(), ['view' => 'ledger'])) }}" data-view="ledger" class="px-3 py-1.5 {{ $view === 'ledger' ? 'bg-forest text-cream' : 'text-forest' }}" @if($view==='ledger') aria-current="true" @endif>Ledger</a>
      <a href="{{ route('laporan.index', array_merge(request()->query(), ['view' => 'record'])) }}" data-view="record" class="px-3 py-1.5 {{ $view === 'record' ? 'bg-forest text-cream' : 'text-forest' }}" @if($view==='record') aria-current="true" @endif>Record</a>
    </div>
  </div>

  <div class="mt-4">
  @if($reports->isEmpty())
    <x-empty title="{{ count($chips) ? 'Tidak ada hasil yang cocok.' : 'Belum ada catatan pengeluaran terverifikasi.' }}" text="{{ count($chips) ? 'Coba ubah atau hapus beberapa filter.' : 'Catatan muncul setelah auditor memverifikasi laporan.' }}">
      @if(count($chips))<a href="{{ route('laporan.index') }}" class="btn btn-primary btn-sm mt-4">Reset filter</a>@endif</x-empty>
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
@endsection
