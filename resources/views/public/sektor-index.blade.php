@extends('layouts.app')
@section('title', 'Sektor fasilitas')
@section('content')
<section class="mx-auto max-w-7xl px-4 py-14">
  <p class="meta">Direktori fasilitas</p>
  <h1 class="rv font-display mt-2 text-5xl text-forest md:text-7xl">Sektor fasilitas kampus.</h1>
  <div class="mt-8 grid gap-6 border-t border-line pt-6 sm:grid-cols-3">
    <x-metric label="Jumlah sektor" :value="$totals['count']" format="int"/>
    <x-metric label="Total alokasi" :value="$totals['allocated']"/>
    <x-metric label="Terverifikasi" :value="$totals['verified']"/>
  </div>
  <form method="GET" x-data="autoFilter()" class="card mt-8 grid gap-3 p-4 md:grid-cols-12">
    <div class="md:col-span-6"><label class="label" for="q">Cari sektor</label><input id="q" name="q" value="{{ request('q') }}" class="input" type="search" @input="go($root)"></div>
    <div class="md:col-span-3"><label class="label" for="filter">Filter</label><select id="filter" name="filter" class="input" @change="$root.requestSubmit()"><option value="">Semua</option><option value="laporan" @selected(request('filter')=='laporan')>Punya laporan terverifikasi</option><option value="ulasan" @selected(request('filter')=='ulasan')>Punya ulasan</option></select></div>
    <div class="md:col-span-3"><label class="label" for="sort">Urutkan</label><select id="sort" name="sort" class="input" @change="$root.requestSubmit()">@foreach(['nama'=>'Nama','anggaran'=>'Anggaran','realisasi'=>'Realisasi','rating'=>'Rating'] as $k=>$v)<option value="{{ $k }}" @selected(request('sort')==$k)>{{ $v }}</option>@endforeach</select></div>
  </form>
  <div class="mt-8 divide-y divide-line border-y border-line">
    @forelse($sectors as $s)
    <a href="{{ route('sektor.show', $s) }}" class="group grid items-center gap-4 py-6 transition-colors hover:bg-cream md:grid-cols-12 md:px-4" data-reveal>
      <p class="num text-sm font-bold text-muted md:col-span-1">0{{ $loop->iteration }}</p>
      <div class="md:col-span-5"><h2 class="font-display text-3xl text-forest group-hover:text-copper">{{ $s->sector_name }}</h2><p class="text-sm text-muted">{{ $s->description }}</p></div>
      <div class="md:col-span-3"><p class="num font-semibold">@rupiah($s->total_allocated_budget)</p><div class="bar-track mt-2"><div class="bar-fill" data-bar="{{ min(100,$s->realization) }}" style="width:{{ min(100,$s->realization) }}%"></div></div><p class="mt-1 text-xs text-muted">Realisasi <span class="num">@pct($s->realization)</span></p></div>
      <p class="text-sm md:col-span-3 md:text-right">{{ $s->rating ? '★ '.$s->rating.' · ' : '' }}{{ $s->approved_count }} ulasan<br><span class="text-muted">{{ $s->verified_count }} laporan terverifikasi</span></p>
    </a>
    @empty <div class="py-8"><x-empty title="Tidak ada sektor yang cocok." text="Ubah kata kunci atau filter."/></div>@endforelse
  </div>
</section>
@endsection
