@extends('layouts.app')
@section('title', $sector->sector_name)
@section('content')
@php
  $total = array_sum($distribution);
  $pctPair = $sector->total_allocated_budget > 0
      ? [round($sector->verified / $sector->total_allocated_budget * 100, 2), round($sector->remaining / $sector->total_allocated_budget * 100, 2)]
      : [0, 0];
@endphp
@php
  $fg = max(0, min(100, $sector->realization)); $yg = round(300 - 280 * $fg / 100);
  $waveG = fn ($y, $amp) => "M0 $y q 52.5 -$amp 105 0".str_repeat(' t 105 0', 7).' V300 H0 Z';
@endphp
<section class="px-3 pt-4">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2.5rem] bg-mist" data-hero-root>
    <div class="dots absolute inset-0 opacity-50" aria-hidden="true"></div>
    <div class="relative grid items-center gap-10 px-6 py-12 md:px-14 lg:grid-cols-12">
      <div class="lg:col-span-7"><a href="{{ route('sektor.index') }}" class="btn btn-ghost btn-sm">← Semua sektor</a>
        <h1 class="font-display mt-6 text-6xl leading-none text-forest md:text-8xl"><span class="split"><span>{{ $sector->sector_name }}</span></span></h1>
        <p data-pop class="mt-4 max-w-xl text-ink/75">{{ $sector->description }}</p>
        <div data-pop style="--i:1" class="mt-8"><p class="meta">Alokasi anggaran</p>
          <p class="num text-4xl font-semibold text-forest md:text-6xl" data-count="{{ $sector->total_allocated_budget }}">@rupiah($sector->total_allocated_budget)</p></div></div>
      <div class="flex justify-center lg:col-span-5">
        <div class="arch-rise relative w-56 md:w-64">
          <svg viewBox="0 0 220 300" class="w-full drop-shadow-xl" role="img" aria-label="Realisasi {{ \App\Support\Fmt::pct($sector->realization) }}">
            <defs><clipPath id="sg"><path d="M10 300V110a100 100 0 0 1 200 0v190z"/></clipPath><linearGradient id="sgl" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F4CF8F"/><stop offset="1" stop-color="#D2683F"/></linearGradient></defs>
            <path d="M10 300V110a100 100 0 0 1 200 0v190z" fill="#FFFBF4" stroke="#B7D4C9" stroke-width="2"/>
            <g clip-path="url(#sg)"><g class="liquid"><g class="wave-b" opacity=".5"><path d="{{ $waveG($yg - 6, 9) }}" fill="#F4CF8F"/></g><g class="wave-a"><path d="{{ $waveG($yg, 11) }}" fill="url(#sgl)"/></g></g></g>
          </svg>
          <div class="pointer-events-none absolute inset-x-0 top-[22%] text-center"><p class="meta">Realisasi</p><p class="font-display text-5xl leading-none text-forest" data-count="{{ $sector->realization }}" data-format="pct">@pct($sector->realization)</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="mx-auto max-w-7xl space-y-16 px-4 py-12">
  {{-- Rincian --}}
  <section class="grid gap-8 lg:grid-cols-12" x-data='{ mode: "amount", pct: @json($pctPair) }'>
    <div class="lg:col-span-5"><p class="meta">Rincian keuangan</p>
      <dl class="mt-3 divide-y divide-line border-y border-line">
        <div class="flex justify-between py-3"><dt>Alokasi</dt><dd class="num font-semibold">@rupiah($sector->total_allocated_budget)</dd></div>
        <div class="flex justify-between py-3"><dt>Terverifikasi</dt><dd class="num font-semibold text-verified">@rupiah($sector->verified)</dd></div>
        <div class="flex justify-between py-3"><dt>Sisa</dt><dd class="num font-semibold">@rupiah($sector->remaining)</dd></div></dl>
      <div class="mt-5 bar-track h-3"><div class="bar-fill h-3" data-bar="{{ min(100,$sector->realization) }}" style="width:{{ min(100,$sector->realization) }}%"></div></div>
      <p class="mt-1 text-xs text-muted">Realisasi = terverifikasi ÷ alokasi × 100 = <span class="num">@pct($sector->realization)</span></p></div>
    <div class="lg:col-span-7"><div class="mb-2 flex items-center justify-between"><p class="meta">Grafik anggaran</p>
      <div class="inline-flex overflow-hidden rounded-full border border-forest text-sm" role="group"><button type="button" class="px-3 py-1" :class="mode==='amount' ? 'bg-forest text-cream' : ''" @click="mode='amount'; window.setSectorChart('amount')">Nominal</button><button type="button" class="px-3 py-1" :class="mode==='pct' ? 'bg-forest text-cream' : ''" @click="mode='pct'; window.setSectorChart('pct')">Persen</button></div></div>
      <div class="card p-4"><div class="h-64"><canvas id="sectorChart" role="img" aria-label="Grafik alokasi, terverifikasi, dan sisa anggaran sektor {{ $sector->sector_name }}"></canvas></div></div></div>
  </section>

  {{-- Timeline --}}
  <section><p class="meta">Linimasa pengeluaran</p>
    @if($timeline->isEmpty())<x-empty class="mt-4" title="Belum ada pengeluaran terverifikasi di sektor ini."/>
    @else<ol class="mt-6 border-l-2 border-forest pl-6">@foreach($timeline as $t)
      <li class="relative pb-8" data-reveal><span class="absolute -left-[33px] top-1.5 h-3 w-3 border-2 border-forest bg-paper"></span>
        <p class="meta">{{ \App\Support\Fmt::date($t->verified_at) }}</p>
        <a href="{{ route('laporan.show', $t) }}" class="font-display text-2xl text-forest hover:text-copper">{{ $t->title }}</a>
        <p class="text-sm text-muted">{{ $t->vendor_name }} · Dokumen {{ $t->hasDocument() ? 'tersedia' : 'belum tersedia' }}</p>
        <p class="num font-semibold text-copper">@rupiah($t->amount)</p></li>@endforeach</ol>@endif</section>

  {{-- Ulasan --}}
  <section class="grid gap-10 lg:grid-cols-12" id="ulasan">
    <div class="lg:col-span-5"><p class="meta">Ulasan fasilitas</p>
      <p class="num mt-2 text-6xl font-semibold text-copper">{{ $sector->rating ?? '—' }}<span class="text-xl text-muted"> / 5</span></p>
      <p class="text-sm text-muted">{{ $sector->approved_count }} ulasan disetujui</p>
      <ul class="mt-4 space-y-1.5 text-sm">@foreach($distribution as $star => $n)<li class="flex items-center gap-2"><span class="num w-6">{{ $star }}★</span><div class="bar-track flex-1"><div class="bar-fill bg-copper" style="width:{{ $total ? round($n/$total*100) : 0 }}%;background:var(--copper)"></div></div><span class="num w-6 text-right">{{ $n }}</span></li>@endforeach</ul>

      <div class="card mt-8 p-5">
        <p class="font-display text-2xl text-forest">Tulis ulasan</p>
        @auth @if(auth()->user()->isStudent())
          @if($myPending)<p class="mt-2 rounded-2xl border border-pending p-2 text-sm">Anda memiliki {{ $myPending }} ulasan yang sedang menunggu moderasi.</p>@endif
          <form method="POST" action="{{ route('sektor.ulasan.store', $sector) }}" class="mt-3 space-y-3" x-data="{ rating: {{ (int) old('rating', 0) }}, hover: 0, text: @js(old('review_comment','')) }" @submit="$el.querySelector('button[type=submit]').disabled = true">
            @csrf
            <fieldset><legend class="label">Rating</legend>
              <div class="flex gap-1" role="radiogroup" aria-label="Rating 1 sampai 5">
                @for($i=1;$i<=5;$i++)<button type="button" role="radio" :aria-checked="rating==={{ $i }}" aria-label="{{ $i }} bintang" class="text-3xl leading-none transition-transform hover:scale-110" :class="(hover||rating) >= {{ $i }} ? 'text-copper' : 'text-line'" @mouseenter="hover={{ $i }}" @mouseleave="hover=0" @click="rating={{ $i }}">★</button>@endfor</div>
              <input type="hidden" name="rating" :value="rating">@error('rating')<p class="field-err">{{ $message }}</p>@enderror</fieldset>
            <div><label class="label" for="review_comment">Komentar</label><textarea id="review_comment" name="review_comment" rows="4" maxlength="500" x-model="text" class="input @error('review_comment') err @enderror" required></textarea>
              <div class="flex justify-between text-xs text-muted"><span>@error('review_comment')<span class="field-err">{{ $message }}</span>@else Minimal 10 karakter @enderror</span><span class="num" x-text="text.length+'/500'"></span></div></div>
            <p class="text-xs text-muted">Ulasan akan dipublikasikan setelah dimoderasi oleh admin.</p>
            <button type="submit" class="btn btn-primary w-full disabled:opacity-50" :disabled="rating===0 || text.length<10">Kirim ulasan</button>
          </form>
        @else <p class="mt-2 text-sm text-muted">Hanya akun mahasiswa yang dapat mengirim ulasan.</p> @endif
        @else <p class="mt-2 text-sm text-muted">Masuk sebagai mahasiswa untuk menulis ulasan.</p><a href="{{ route('login') }}" class="btn btn-ghost btn-sm mt-3">Masuk</a> @endauth
      </div></div>
    <div class="lg:col-span-7">
      <div class="mb-3 flex justify-end gap-2 text-sm">@foreach(['newest'=>'Terbaru','highest'=>'Tertinggi','lowest'=>'Terendah'] as $k=>$v)<a href="{{ route('sektor.show', [$sector, 'sort'=>$k]) }}#ulasan" class="rounded-full border px-3 py-1 {{ $sort===$k ? 'border-forest bg-forest text-cream' : 'border-line' }}">{{ $v }}</a>@endforeach</div>
      @forelse($reviews as $rv)<figure class="rule-t py-4"><div class="flex justify-between text-sm"><span class="font-semibold text-copper" aria-label="Rating {{ $rv->rating }} dari 5">{{ str_repeat('★',$rv->rating) }}<span class="text-line">{{ str_repeat('★',5-$rv->rating) }}</span></span><span class="text-xs text-muted">{{ \App\Support\Fmt::date($rv->created_at) }}</span></div><blockquote class="mt-1">{{ $rv->review_comment }}</blockquote><figcaption class="mt-1 text-xs text-muted">{{ $rv->display_name }}</figcaption></figure>
      @empty<x-empty title="Belum ada ulasan fasilitas yang dipublikasikan."/>@endforelse
      <div class="mt-4">{{ $reviews->links() }}</div></div>
  </section>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var A = {{ $sector->total_allocated_budget }}, V = {{ $sector->verified }}, R = {{ $sector->remaining }};
  var ctx = document.getElementById('sectorChart'); if (!ctx || !window.Chart) return;
  var labels = ['Alokasi', 'Terverifikasi', 'Sisa'];
  var rp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };
  var mode = 'amount';
  var chart = new Chart(ctx, { type: 'bar', data: { labels: labels, datasets: [{ data: [A, V, R], backgroundColor: ['#B7D4C9', '#2E8B67', '#D2683F'] }] },
    options: { maintainAspectRatio: false, animation: { duration: 900 }, plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return mode === 'pct' ? c.parsed.y.toFixed(2).replace('.', ',') + '%' : rp(c.parsed.y); } } } },
      scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return mode === 'pct' ? v + '%' : (v >= 1e9 ? (v / 1e9) + ' M' : (v / 1e6) + ' jt'); } } } } } });
  window.setSectorChart = function (m) {
    mode = m;
    chart.data.datasets[0].data = m === 'pct' ? [A > 0 ? 100 : 0, A > 0 ? V / A * 100 : 0, A > 0 ? R / A * 100 : 0] : [A, V, R];
    chart.update();
  };
});
</script>
@endpush
@endsection
