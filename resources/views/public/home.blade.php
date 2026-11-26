@extends('layouts.app')
<<<<<<< HEAD
@section('title', 'Ke mana setiap rupiah mengalir?')
@section('content')
@php
  $wave = fn ($y, $amp, $bottom) => "M0 $y q 52.5 -$amp 105 0".str_repeat(' t 105 0', 7)." V$bottom H0 Z";
  $f = max(3, min(100, $overview['realization']));
  $heroY = round(560 - 540 * $f / 100);
  $ringOff = fn ($p) => round(339.29 * (1 - min(100, max(0, $p)) / 100), 2);
  $map = $sectors->values()->map(fn ($s, $i) => [
    'i' => $i, 'name' => $s->sector_name, 'allocated' => \App\Support\Fmt::rupiah($s->total_allocated_budget),
    'verified' => \App\Support\Fmt::rupiah($s->verified), 'remaining' => \App\Support\Fmt::rupiah($s->remaining),
    'pct' => $s->realization, 'pctText' => \App\Support\Fmt::pct($s->realization), 'url' => route('sektor.show', $s),
    'share' => $overview['allocated'] > 0 ? $s->total_allocated_budget / $overview['allocated'] : 0,
  ]);
@endphp

{{-- ===== HERO ===== --}}
<section class="cursor-glow relative overflow-hidden" data-hero-root>
  <svg class="drift pointer-events-none absolute -right-24 -top-10 w-[60rem] max-w-none opacity-70" viewBox="0 0 600 500" fill="none" stroke="#B7D4C9" stroke-width="1.2" aria-hidden="true">
    <path d="M300 60c90 0 170 50 190 130s-30 150-110 190-200 30-250-30-30-170 30-230 80-60 140-60z"/><path d="M300 100c70 0 130 40 148 100s-24 118-88 148-158 24-196-24-24-134 24-180 60-44 112-44z"/><path d="M300 140c50 0 92 30 104 76s-20 86-66 106-114 16-140-18-14-98 22-130 42-34 80-34z"/><path d="M300 180c32 0 56 18 62 48s-14 54-42 64-70 6-86-14-8-58 14-78 26-20 52-20z"/>
  </svg>
  <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 pb-24 pt-10 lg:grid-cols-12 lg:pt-16">
    <div class="lg:col-span-7">
      <p data-pop style="--i:0" class="pill"><span class="pulse-dot inline-block h-2 w-2 rounded-full bg-copper"></span> SDG 16.6 · Transparansi kampus</p>
      <h1 class="font-display mt-6 text-[3.3rem] leading-[.98] text-forest sm:text-7xl lg:text-[6rem]">
        <span class="split"><span style="--i:0">Ke mana setiap</span></span>
        <span class="split"><span style="--i:1"><em class="relative inline-block text-copper">rupiah<svg class="uline absolute -bottom-1 left-0 w-full" height="14" viewBox="0 0 200 14" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M2 9C40 2 70 13 110 7s60-5 88 1" stroke="#E9956E" stroke-width="4" fill="none" stroke-linecap="round"/></svg></em> mengalir?</span></span>
      </h1>
      <p data-pop style="--i:1" class="mt-7 max-w-xl text-base text-ink/75 md:text-lg">Telusuri catatan keuangan di balik fasilitas kampus. Ikuti pengeluaran terverifikasi, periksa bukti pendukungnya, dan lihat bagaimana anggaran berubah menjadi bangunan, jaringan, dan ruang belajar.</p>
      <div data-pop style="--i:2" class="mt-9 flex flex-wrap items-center gap-4">
        <a href="{{ route('laporan.index') }}" class="btn btn-primary px-7 py-4 text-[15px]" data-magnet>Explore the Ledger <span class="arr">→</span></a>
        <a href="#perjalanan" class="btn btn-ghost px-7 py-4 text-[15px]">Discover How It Works</a>
      </div>
      <dl data-pop style="--i:3" class="mt-12 flex flex-wrap gap-x-10 gap-y-4 border-t border-line pt-6">
        <div><dt class="meta">Laporan terverifikasi</dt><dd class="num text-3xl font-semibold text-forest" data-count="{{ $overview['verified_count'] }}" data-format="int">{{ $overview['verified_count'] }}</dd></div>
        <div><dt class="meta">Sektor fasilitas</dt><dd class="num text-3xl font-semibold text-forest" data-count="{{ $overview['sector_count'] }}" data-format="int">{{ $overview['sector_count'] }}</dd></div>
        <div><dt class="meta">Rating mahasiswa</dt><dd class="num text-3xl font-semibold text-forest">{{ $ratings['avg'] ? number_format($ratings['avg'], 1, ',', '.') : '—' }}<span class="text-base text-muted"> / 5</span></dd></div>
      </dl>
    </div>

    <div class="relative mx-auto w-full max-w-[26rem] lg:col-span-5 lg:max-w-none">
      <div class="arch-rise relative mx-auto max-w-[26rem]">
        <svg viewBox="0 0 420 560" class="w-full drop-shadow-[0_40px_50px_rgba(15,61,62,.35)]" role="img" aria-label="Realisasi terverifikasi {{ \App\Support\Fmt::pct($overview['realization']) }} dari total alokasi">
          <defs>
            <linearGradient id="gArch" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1E7A73"/><stop offset="1" stop-color="#0A2A2C"/></linearGradient>
            <linearGradient id="gLiq" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F4CF8F"/><stop offset="1" stop-color="#D2683F"/></linearGradient>
            <clipPath id="archClip"><path d="M20 560V210a190 190 0 0 1 380 0v350z"/></clipPath>
          </defs>
          <path d="M20 560V210a190 190 0 0 1 380 0v350z" fill="url(#gArch)"/>
          <g clip-path="url(#archClip)">
            <g fill="none" stroke="#FFFBF4" stroke-opacity=".16" stroke-width="1.5"><path d="M62 560V212a148 148 0 0 1 296 0v348"/><path d="M104 560V214a106 106 0 0 1 212 0v346"/><path d="M146 560V216a64 64 0 0 1 128 0v344"/></g>
            <g fill="none" stroke="#F4CF8F" stroke-width="2.2" stroke-linecap="round"><path class="flow" d="M210 0C210 120 120 170 120 330"/><path class="flow" d="M210 0V330" style="animation-delay:-.4s"/><path class="flow" d="M210 0C210 120 300 170 300 330" style="animation-delay:-.8s"/></g>
            <g class="liquid"><g class="wave-b" opacity=".5"><path d="{{ $wave($heroY - 12, 14, 560) }}" fill="#F4CF8F"/></g><g class="wave-a"><path d="{{ $wave($heroY, 18, 560) }}" fill="url(#gLiq)"/></g></g>
          </g>
        </svg>
        <div class="pointer-events-none absolute inset-x-0 top-[24%] text-center text-cream">
          <p class="meta text-sage">Realisasi terverifikasi</p>
          <p class="font-display text-[4.2rem] leading-none sm:text-[5rem]" data-count="{{ $overview['realization'] }}" data-format="pct">@pct($overview['realization'])</p>
          <p class="mt-1 text-xs text-cream/70">dari @rupiah($overview['allocated']) dialokasikan</p>
        </div>
      </div>

      <svg class="spin-slow absolute -left-2 top-4 hidden h-28 w-28 sm:block" viewBox="0 0 120 120" aria-hidden="true"><defs><path id="circ" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0"/></defs><circle cx="60" cy="60" r="56" fill="#FFFBF4" stroke="#E4DCCB"/><text font-size="9.5" font-weight="800" fill="#0F3D3E" letter-spacing="2"><textPath href="#circ" textLength="268" lengthAdjust="spacing">SDG 16.6 · TRANSPARAN · AKUNTABEL ·</textPath></text></svg>
      @foreach($recent->take(2) as $r)
        <a href="{{ route('laporan.show', $r) }}" data-pop style="--i:{{ 4 + $loop->index }}" class="absolute {{ $loop->first ? '-right-1 top-[48%] sm:-right-6' : 'bottom-[10%] -left-1 sm:-left-8' }} z-10 max-w-[15rem]">
          <span class="floaty flex items-center gap-3 rounded-full border border-line bg-cream/95 py-2 pl-2 pr-4 shadow-lift backdrop-blur" style="animation-delay:{{ $loop->first ? '-1s' : '-3.5s' }}">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-verified text-white"><x-icon name="check" :size="16"/></span>
            <span class="min-w-0 text-xs leading-tight"><b class="num block">{{ $r->reference }}</b><span class="block truncate text-muted">{{ \Illuminate\Support\Str::limit($r->title, 26) }}</span><b class="num text-copper">@rupiah($r->amount)</b></span>
          </span>
        </a>
      @endforeach
=======
@section('title', 'FundFlow | Transparansi Keuangan Kampus')
@section('content')
<section class="dev-hero">
  <div class="dev-wrap">
    <p class="dev-kicker">FUNDFlow / PROJECT DEVELOPMENT</p>
    <div class="dev-hero-grid">
      <div>
        <p class="dev-tag">Platform transparansi keuangan kampus</p>
        <h1>Ke mana dana fasilitas kampus <span>digunakan?</span></h1>
        <p class="dev-lead">FundFlow membantu mahasiswa melihat alokasi anggaran, laporan pengeluaran, dan status verifikasi dalam satu tempat.</p>
        <div class="dev-actions">
          <a href="{{ route('transparansi') }}" class="dev-button">Lihat transparansi</a>
          <a href="{{ route('sektor.index') }}" class="dev-button dev-button-light">Jelajahi sektor</a>
        </div>
        <p class="dev-note">Versi pengembangan · Data yang ditampilkan merupakan data demonstrasi.</p>
      </div>
      <div class="dev-summary">
        <div class="dev-summary-head"><span>Ringkasan keuangan</span><span class="dev-status">Data demo</span></div>
        <div class="dev-big-number">@rupiah($overview['verified'])</div>
        <p>Pengeluaran terverifikasi</p>
        <div class="dev-summary-row"><span>Total alokasi</span><b>@rupiah($overview['allocated'])</b></div>
        <div class="dev-summary-row"><span>Sisa alokasi</span><b>@rupiah($overview['remaining'])</b></div>
        <div class="dev-summary-row"><span>Realisasi</span><b>@pct($overview['realization'])</b></div>
        <div class="dev-progress"><span style="width:{{ min(100, max(0, $overview['realization'])) }}%"></span></div>
      </div>
    </div>
  </div>
</section>

<section class="dev-wrap dev-section">
  <div class="dev-section-heading">
    <div><p class="dev-kicker">01 / RINGKASAN</p><h2>Gambaran umum</h2></div>
    <p>Informasi dasar mengenai alokasi dan penggunaan dana fasilitas kampus.</p>
  </div>
  <div class="dev-stats">
    <article><span>Total alokasi</span><strong>@rupiah($overview['allocated'])</strong><small>Anggaran seluruh sektor</small></article>
    <article><span>Terverifikasi</span><strong>@rupiah($overview['verified'])</strong><small>Pengeluaran yang disetujui</small></article>
    <article><span>Laporan terverifikasi</span><strong>{{ $overview['verified_count'] }}</strong><small>Catatan yang sudah diperiksa</small></article>
    <article><span>Realisasi</span><strong>@pct($overview['realization'])</strong><small>Persentase dari total alokasi</small></article>
  </div>
</section>

<section class="dev-band">
  <div class="dev-wrap dev-section">
    <div class="dev-section-heading">
      <div><p class="dev-kicker">02 / SEKTOR</p><h2>Alokasi per sektor</h2></div>
      <a href="{{ route('sektor.index') }}">Lihat semua sektor →</a>
    </div>
    <div class="dev-sector-grid">
      @forelse($sectors as $sector)
        <a class="dev-sector" href="{{ route('sektor.show', $sector) }}">
          <div class="dev-sector-top"><span>{{ $loop->iteration }}.</span><span>{{ $sector->rating ? '★ '.number_format($sector->rating, 1) : 'Belum ada rating' }}</span></div>
          <h3>{{ $sector->sector_name }}</h3>
          <p>{{ \Illuminate\Support\Str::limit($sector->description, 105) }}</p>
          <div class="dev-sector-numbers"><span>Alokasi</span><b>@rupiah($sector->total_allocated_budget)</b></div>
          <div class="dev-sector-numbers"><span>Terverifikasi</span><b>@rupiah($sector->verified)</b></div>
          <div class="dev-progress"><span style="width:{{ min(100, max(0, $sector->realization)) }}%"></span></div>
          <small>Realisasi {{ \App\Support\Fmt::pct($sector->realization) }} · {{ $sector->approved_count }} ulasan</small>
        </a>
      @empty
        <p>Data sektor belum tersedia.</p>
      @endforelse
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    </div>
  </div>
</section>

<<<<<<< HEAD
{{-- ===== 01 ALOKASI ===== --}}
<section class="px-3">
  <div class="rv relative mx-auto max-w-7xl overflow-hidden rounded-[3rem] bg-deep text-cream grain" data-rv="zoom">
    <div class="dots-light absolute inset-0" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute -right-16 -top-16 opacity-[.12]" width="420" height="420" viewBox="0 0 420 420" fill="none" stroke="#B7D4C9" stroke-width="1.5" aria-hidden="true"><circle cx="210" cy="210" r="90"/><circle cx="210" cy="210" r="140"/><circle cx="210" cy="210" r="190"/></svg>
    <div class="relative grid gap-12 p-8 md:p-14 lg:grid-cols-12" data-inview>
      <div class="lg:col-span-7">
        <p class="meta text-sage">01 / ALOKASI</p>
        <p class="meta mt-8 text-sage">Pengeluaran terverifikasi</p>
        <p class="font-display text-[3.2rem] leading-none sm:text-7xl lg:text-[6.2rem]" data-count="{{ $overview['verified'] }}">@rupiah($overview['verified'])</p>
        <p class="mt-4 max-w-md text-cream/65">Hanya laporan yang telah disahkan auditor yang dihitung. Pending dan ditolak tidak pernah ikut terhitung.</p>
        <dl class="mt-10 grid gap-8 sm:grid-cols-3">
          <div><dt class="meta text-sage">Total alokasi</dt><dd class="num mt-1 text-xl font-semibold" data-count="{{ $overview['allocated'] }}">@rupiah($overview['allocated'])</dd></div>
          <div><dt class="meta text-sage">Sisa alokasi</dt><dd class="num mt-1 text-xl font-semibold" data-count="{{ $overview['remaining'] }}">@rupiah($overview['remaining'])</dd></div>
          <div><dt class="meta text-sage">Laporan terverifikasi</dt><dd class="num mt-1 text-xl font-semibold" data-count="{{ $overview['verified_count'] }}" data-format="int">{{ $overview['verified_count'] }}</dd></div>
        </dl>
      </div>
      <div class="flex items-center justify-center lg:col-span-5">
        <div class="relative h-64 w-64">
          <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90"><circle cx="60" cy="60" r="54" fill="none" stroke="#FFFBF4" stroke-opacity=".12" stroke-width="9"/><circle class="ring" cx="60" cy="60" r="54" fill="none" stroke="url(#ringG)" stroke-width="9" stroke-linecap="round" stroke-dasharray="339.29" stroke-dashoffset="{{ $ringOff($overview['realization']) }}" style="--off:{{ $ringOff($overview['realization']) }}"/><defs><linearGradient id="ringG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#F4CF8F"/><stop offset="1" stop-color="#E9956E"/></linearGradient></defs></svg>
          <div class="absolute inset-0 flex flex-col items-center justify-center"><p class="num text-4xl font-semibold" data-count="{{ $overview['realization'] }}" data-format="pct">@pct($overview['realization'])</p><p class="meta text-sage">realisasi</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== 02 PETA ALOKASI ===== --}}
<section class="mx-auto max-w-7xl px-4 py-28" x-data='{ active: 0, sectors: @json($map) }'>
  <div class="grid gap-12 lg:grid-cols-12">
    <div class="lg:col-span-4">
      <p class="meta rv">02 / PENGELUARAN</p>
      <h2 class="font-display rv mt-3 text-5xl text-forest md:text-6xl">Follow the <em class="text-copper">Allocation.</em></h2>
      <p class="rv mt-4 text-ink/75">Setiap cabang adalah satu sektor: tebal garis menunjukkan porsi alokasi, panjang bar menunjukkan realisasi. Arahkan kursor atau fokuskan, klik untuk membuka detailnya.</p>
      <div class="rv card leaf mt-7 p-6" aria-live="polite">
        <p class="meta">Sektor terpilih</p>
        <p class="font-display text-4xl text-forest" x-text="sectors[active].name"></p>
        <dl class="mt-4 space-y-2 text-sm">
          <div class="flex justify-between"><dt class="text-muted">Alokasi</dt><dd class="num font-semibold" x-text="sectors[active].allocated"></dd></div>
          <div class="flex justify-between"><dt class="text-muted">Terverifikasi</dt><dd class="num font-semibold" x-text="sectors[active].verified"></dd></div>
          <div class="flex justify-between"><dt class="text-muted">Sisa</dt><dd class="num font-semibold" x-text="sectors[active].remaining"></dd></div>
          <div class="flex justify-between"><dt class="text-muted">Realisasi</dt><dd class="num font-semibold text-copper" x-text="sectors[active].pctText"></dd></div>
        </dl>
        <a :href="sectors[active].url" class="btn btn-primary btn-sm mt-5">Buka detail sektor <span class="arr">→</span></a>
      </div>
    </div>
    <div class="rv lg:col-span-8" data-rv="right">
      <svg viewBox="0 0 720 380" class="w-full" role="group" aria-label="Peta alokasi per sektor">
        <circle cx="64" cy="190" r="50" fill="#0F3D3E"/><circle cx="64" cy="190" r="62" fill="none" stroke="#B7D4C9" stroke-dasharray="3 6"/>
        <text x="64" y="186" fill="#FFFBF4" font-size="15" font-weight="800" text-anchor="middle" font-family="Inter">ALOKASI</text><text x="64" y="206" fill="#B7D4C9" font-size="11" text-anchor="middle">Total</text>
        @foreach($map as $m)
          @php $cy = 52 + $m['i'] * 92; @endphp
          <path d="M114 190 C 210 190, 220 {{ $cy }}, 310 {{ $cy }}" fill="none" stroke-linecap="round" stroke="#B7D4C9" stroke-opacity=".6" stroke-width="{{ round(3 + $m['share'] * 16, 1) }}"/>
          <path d="M114 190 C 210 190, 220 {{ $cy }}, 310 {{ $cy }}" fill="none" stroke-linecap="round" stroke="#D2683F" stroke-width="3" :class="active==={{ $m['i'] }} ? 'flow' : ''" :opacity="active==={{ $m['i'] }} ? 1 : 0" style="transition:opacity .3s"/>
          <g tabindex="0" role="link" aria-label="{{ $m['name'] }}, realisasi {{ $m['pctText'] }}" style="cursor:pointer;outline:none"
             @mouseenter="active={{ $m['i'] }}" @focus="active={{ $m['i'] }}" @click="window.location=sectors[{{ $m['i'] }}].url" @keydown.enter="window.location=sectors[{{ $m['i'] }}].url">
            <rect x="310" y="{{ $cy - 34 }}" width="400" height="68" rx="34" :fill="active==={{ $m['i'] }} ? '#0F3D3E' : '#FFFBF4'" :stroke="active==={{ $m['i'] }} ? '#0F3D3E' : '#E4DCCB'" stroke-width="1.5" style="transition:fill .35s,stroke .35s"/>
            <text x="338" y="{{ $cy - 6 }}" font-size="17" font-weight="700" :fill="active==={{ $m['i'] }} ? '#FFFBF4' : '#0F3D3E'" style="transition:fill .35s">{{ $m['name'] }}</text>
            <text x="684" y="{{ $cy - 6 }}" font-size="15" font-weight="800" fill="#D2683F" text-anchor="end" font-family="Inter">{{ $m['pctText'] }}</text>
            <rect x="338" y="{{ $cy + 10 }}" width="346" height="8" rx="4" :fill="active==={{ $m['i'] }} ? '#FFFBF4' : '#EFE4CE'" :fill-opacity="active==={{ $m['i'] }} ? .2 : 1"/>
            <rect x="338" y="{{ $cy + 10 }}" width="{{ max(8, round(346 * min(100, $m['pct']) / 100, 1)) }}" height="8" rx="4" :fill="active==={{ $m['i'] }} ? '#F4CF8F' : '#1E7A73'" style="transition:fill .35s"/>
          </g>
        @endforeach
      </svg>
    </div>
  </div>
</section>

{{-- ===== EMPAT SEKTOR (arch) ===== --}}
<section class="relative overflow-hidden bg-sand/60 py-28">
  <div class="dots absolute inset-0 opacity-60" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-7xl px-4">
    <p class="meta rv">Empat sektor fasilitas</p>
    <h2 class="font-display rv mt-3 max-w-3xl text-5xl text-forest md:text-6xl">Setiap lengkung terisi sebanyak dana yang <em class="text-copper">sudah terverifikasi.</em></h2>
    <div class="mt-16 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
      @foreach($sectors as $s)
        @php $fs = max(0, min(100, $s->realization)); $ys = round(320 - 300 * $fs / 100); @endphp
        <a href="{{ route('sektor.show', $s) }}" class="group block {{ $loop->odd ? '' : 'lg:mt-16' }}" data-tilt data-inview>
          <svg viewBox="0 0 220 320" class="w-full" role="img" aria-label="{{ $s->sector_name }}: realisasi {{ \App\Support\Fmt::pct($s->realization) }}">
            <defs><clipPath id="ac{{ $loop->index }}"><path d="M10 320V110a100 100 0 0 1 200 0v210z"/></clipPath>
              <linearGradient id="al{{ $loop->index }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1E7A73"/><stop offset="1" stop-color="#0F3D3E"/></linearGradient></defs>
            <path d="M10 320V110a100 100 0 0 1 200 0v210z" fill="#FFFBF4" stroke="#B7D4C9" stroke-width="2"/>
            <g clip-path="url(#ac{{ $loop->index }})">
              <g class="liquid"><g class="wave-b" opacity=".45"><path d="{{ $wave($ys - 7, 9, 320) }}" fill="#B7D4C9"/></g><g class="wave-a"><path d="{{ $wave($ys, 11, 320) }}" fill="url(#al{{ $loop->index }})"/></g></g>
              <g stroke="#0F3D3E" stroke-opacity=".25" stroke-width="1.5">@foreach([25,50,75] as $t)<path d="M10 {{ 320 - 3 * $t }}h16"/>@endforeach</g>
            </g>
            <g font-size="9" fill="#0F3D3E" fill-opacity=".55" font-family="Inter" font-weight="700">@foreach([25,50,75] as $t)<text x="32" y="{{ 323 - 3 * $t }}">{{ $t }}%</text>@endforeach</g>
          </svg>
          <div class="mt-5 px-1">
            <div class="flex items-baseline justify-between gap-3"><h3 class="font-display text-3xl text-forest transition-colors group-hover:text-copper">{{ $s->sector_name }}</h3><p class="num text-lg font-bold text-copper">@pct($s->realization)</p></div>
            <p class="mt-1 line-clamp-2 text-sm text-muted">{{ $s->description }}</p>
            <p class="num mt-3 text-sm"><b>@rupiah($s->verified)</b> <span class="text-muted">dari @rupiah($s->total_allocated_budget)</span></p>
            <p class="mt-1 text-xs text-muted">{{ $s->rating ? '★ '.$s->rating.' · ' : '' }}{{ $s->approved_count }} ulasan disetujui</p>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- ===== 03 REKAMAN TERBARU ===== --}}
<section class="mx-auto max-w-7xl px-4 py-28" x-data="{ d: null }" @keydown.escape.window="d=null">
  <p class="meta rv">03 / VERIFIKASI</p>
  <h2 class="font-display rv mt-3 max-w-3xl text-5xl text-forest md:text-6xl">Recently Entered. <em class="text-copper">Carefully Verified.</em></h2>
  @if($recent->isEmpty())
    <x-empty class="mt-10" title="Belum ada catatan pengeluaran terverifikasi." text="Catatan akan muncul setelah auditor menyetujui laporan staf."/>
  @else
  <ul class="mt-10 space-y-3" data-stagger>
    @foreach($recent as $r)
    <li>
      <button type="button" @click="d=@js($r->publicPayload())" class="group grid w-full items-center gap-x-5 gap-y-1 rounded-[2rem] border border-transparent bg-cream px-5 py-4 text-left shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-sage hover:bg-white sm:grid-cols-12">
        <span class="num text-sm font-bold text-copper sm:col-span-1">{{ $r->reference }}</span>
        <span class="sm:col-span-4"><b class="block font-semibold text-forest">{{ $r->title }}</b><span class="text-sm text-muted">{{ $r->vendor_name }}</span></span>
        <span class="sm:col-span-2"><span class="inline-block rounded-full bg-mist px-3 py-1 text-xs font-bold text-forest">{{ $r->sector->sector_name }}</span></span>
        <span class="num font-semibold sm:col-span-2 sm:text-right">@rupiah($r->amount)</span>
        <span class="text-sm text-muted sm:col-span-2">{{ \App\Support\Fmt::date($r->verified_at) }} · {{ $r->hasDocument() ? 'Dokumen ada' : 'Tanpa dokumen' }}</span>
        <span class="hidden justify-self-end rounded-full bg-forest p-2 text-cream transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1 sm:col-span-1 sm:block"><x-icon name="arrow-up-right" :size="16"/></span>
      </button>
    </li>
    @endforeach
  </ul>
  @endif
  <div class="rv mt-8"><a href="{{ route('laporan.index') }}" class="btn btn-ghost">Lihat seluruh arsip <span class="arr">→</span></a></div>
  @include('partials.drawer')
</section>

{{-- ===== 04 PERJALANAN ===== --}}
<section id="perjalanan" class="px-3">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[3rem] bg-forest text-cream grain" x-data='{ s: 0, steps: [
    {t:"Recorded", d:"Staf kampus mencatat informasi pengeluaran: judul, sektor, vendor, dan nominal."},
    {t:"Documented", d:"Bukti pendukung (PDF, JPG, PNG) diunggah dan disimpan pada penyimpanan privat."},
    {t:"Verified", d:"Auditor berwenang memeriksa kiriman, lalu menyetujui atau menolak dengan alasan tertulis."},
    {t:"Published", d:"Hanya laporan terverifikasi yang tampil publik. Ulasan mahasiswa juga melalui moderasi."}] }'>
    <div class="dots-light absolute inset-0" aria-hidden="true"></div>
    <div class="relative p-8 md:p-16">
      <p class="meta rv text-sage">04 / AKUNTABILITAS</p>
      <h2 class="font-display rv mt-3 text-5xl md:text-6xl">Perjalanan sebuah <em class="text-butter">catatan.</em></h2>
      <div class="relative mt-16">
        <svg class="absolute inset-x-0 top-0 hidden h-20 w-full md:block" viewBox="0 0 1000 80" preserveAspectRatio="none" fill="none" aria-hidden="true">
          <path d="M125 40C200 0 300 80 375 40S550 0 625 40 800 80 875 40" stroke="#FFFBF4" stroke-opacity=".2" stroke-width="2" vector-effect="non-scaling-stroke"/>
          <path pathLength="1" d="M125 40C200 0 300 80 375 40S550 0 625 40 800 80 875 40" stroke="#E9956E" stroke-width="3" stroke-linecap="round" stroke-dasharray="1" :stroke-dashoffset="1 - s/3" style="transition:stroke-dashoffset .8s cubic-bezier(.22,.61,.36,1)" vector-effect="non-scaling-stroke"/>
        </svg>
        <ol class="relative grid gap-8 md:grid-cols-4">
          <template x-for="(st,i) in steps" :key="i">
            <li class="md:text-center"><button type="button" class="group md:mx-auto md:block" @click="s=i" @mouseenter="s=i" :aria-current="s===i ? 'step' : null">
              <span class="num mx-auto flex h-20 w-20 items-center justify-center rounded-full border-2 text-xl font-bold transition-all duration-500" :class="s>=i ? 'scale-100 border-copper bg-copper text-white shadow-lift' : 'scale-90 border-cream/30 bg-forest text-cream/60'" x-text="'0'+(i+1)"></span>
              <span class="mt-4 block font-display text-3xl transition-colors" :class="s===i ? 'text-butter' : ''" x-text="st.t"></span></button></li>
          </template>
        </ol>
        <p class="mx-auto mt-10 max-w-2xl text-lg text-cream/80 md:text-center" x-text="steps[s].d" aria-live="polite"></p>
      </div>
    </div>
  </div>
</section>

{{-- ===== BUKTI ===== --}}
<section class="mx-auto max-w-7xl px-4 py-28">
  <div class="grid items-center gap-14 lg:grid-cols-12">
    <div class="lg:col-span-5"><p class="meta rv">Pratinjau bukti</p>
      <h2 class="font-display rv mt-3 text-5xl text-forest md:text-6xl">Setiap angka punya <em class="text-copper">dokumen.</em></h2>
      <p class="rv mt-4 text-ink/75">Dokumen hanya dapat dibuka publik setelah laporan terverifikasi. Berkas laporan yang belum diverifikasi tetap privat.</p></div>
    <div class="rv lg:col-span-7" data-rv="right">
      @if($featuredDoc)
        <a href="{{ route('laporan.show', $featuredDoc) }}" class="card card-hover relative block rotate-[-1.5deg] p-8">
          <x-stamp status="verified" class="absolute right-6 top-6"/>
          <p class="meta">{{ $featuredDoc->reference }} · {{ strtoupper($featuredDoc->docExtension()) }}</p><p class="font-display mt-2 max-w-md text-4xl text-forest">{{ $featuredDoc->title }}</p><p class="mt-1 text-muted">{{ $featuredDoc->sector->sector_name }}</p>
          <div class="mt-8 space-y-2" aria-hidden="true"><div class="h-2 w-5/6 rounded-full bg-sand"></div><div class="h-2 w-2/3 rounded-full bg-sand"></div><div class="h-2 w-3/4 rounded-full bg-sand"></div></div>
          <span class="btn btn-primary btn-sm mt-8">Pratinjau dokumen <span class="arr">→</span></span></a>
      @else
        <div class="card relative rotate-[-1.5deg] border-dashed p-8"><p class="meta">Status contoh</p><p class="font-display mt-2 text-4xl text-forest">Contoh dokumen belum tersedia</p>
          <p class="mt-3 max-w-md text-sm text-muted">Ini hanya placeholder berlabel. Dokumen asli tampil di sini setelah staf mengunggah bukti dan auditor memverifikasinya.</p>
          <div class="mt-6 space-y-2" aria-hidden="true"><div class="h-2 w-5/6 rounded-full bg-sand"></div><div class="h-2 w-2/3 rounded-full bg-sand"></div></div></div>
      @endif
    </div>
  </div>
</section>

{{-- ===== ULASAN ===== --}}
<section class="relative overflow-hidden bg-sand/60 py-28">
  <div class="relative mx-auto max-w-7xl px-4">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <h2 class="font-display rv max-w-2xl text-5xl text-forest md:text-6xl">Angka bercerita satu hal. <em class="text-copper">Mahasiswa mengalami hal lain.</em></h2>
      <p class="num rv text-right"><span class="font-display text-7xl text-copper">{{ $ratings['avg'] ? number_format($ratings['avg'], 1, ',', '.') : '—' }}</span><span class="text-muted"> / 5</span><br><span class="text-sm text-muted">{{ $ratings['count'] }} ulasan disetujui</span></p>
    </div>
    @if($reviews->isEmpty())
      <x-empty class="mt-10" title="Belum ada ulasan fasilitas yang dipublikasikan."/>
    @else
    <div class="mt-12 grid gap-5 md:grid-cols-6" data-stagger>
      @foreach($reviews as $rv)
      <figure class="card {{ $loop->first ? 'leaf md:col-span-4 md:row-span-2 p-9' : 'md:col-span-2 p-6' }} card-hover">
        <span class="font-display text-7xl leading-none text-sage" aria-hidden="true">“</span>
        <blockquote class="{{ $loop->first ? 'font-display text-3xl leading-snug text-forest md:text-4xl' : 'text-[15px]' }} -mt-6">{{ $rv->review_comment }}</blockquote>
        <figcaption class="mt-5 flex items-center justify-between gap-2 text-xs"><span><b class="text-sm">{{ $rv->display_name }}</b><br><span class="text-muted">{{ $rv->sector->sector_name }} · {{ \App\Support\Fmt::date($rv->created_at) }}</span></span>
          <span class="text-base font-bold text-copper" aria-label="Rating {{ $rv->rating }} dari 5">{{ str_repeat('★', $rv->rating) }}<span class="text-line">{{ str_repeat('★', 5 - $rv->rating) }}</span></span></figcaption></figure>
      @endforeach
    </div>
    @endif
  </div>
</section>

{{-- ===== SDG ===== --}}
<section class="mx-auto max-w-7xl px-4 py-28">
  <div class="grid items-center gap-12 lg:grid-cols-12">
    <div class="lg:col-span-5" data-parallax="6"><p class="font-display outline-text text-[8.5rem] leading-none sm:text-[13rem]" aria-label="SDG 16.6">16.6</p></div>
    <div class="lg:col-span-7"><p class="meta rv">Tujuan Pembangunan Berkelanjutan</p>
      <h2 class="font-display rv mt-3 text-5xl text-forest md:text-6xl">Institusi yang efektif, akuntabel, dan <em class="text-copper">transparan.</em></h2>
      <ul class="mt-8 grid gap-4 text-sm sm:grid-cols-2" data-stagger>
        <li class="card p-5"><b class="font-display text-2xl text-forest">Informasi keuangan publik</b><br><span class="text-muted">Realisasi anggaran per sektor dapat dibaca siapa saja.</span></li>
        <li class="card p-5"><b class="font-display text-2xl text-forest">Akuntabilitas institusi</b><br><span class="text-muted">Setiap pengeluaran terhubung ke pencatat dan pemverifikasinya.</span></li>
        <li class="card p-5"><b class="font-display text-2xl text-forest">Mekanisme verifikasi</b><br><span class="text-muted">Hanya data yang disahkan auditor yang dihitung.</span></li>
        <li class="card p-5"><b class="font-display text-2xl text-forest">Partisipasi mahasiswa</b><br><span class="text-muted">Ulasan fasilitas dimoderasi sebelum tampil.</span></li></ul>
      <p class="mt-5 text-xs text-muted">FundFlow adalah proyek akademik dengan data demonstrasi dan tidak mengklaim capaian institusi apa pun.</p></div>
  </div>
</section>

{{-- ===== CTA ===== --}}
<section class="px-3">
  <div class="rv relative mx-auto max-w-7xl overflow-hidden rounded-[3rem] bg-forest text-cream" data-rv="zoom">
    <svg class="pointer-events-none absolute -bottom-10 right-4 hidden opacity-20 md:block" width="360" height="380" viewBox="0 0 240 260" fill="none" stroke="#B7D4C9" stroke-width="1.2" aria-hidden="true"><path d="M10 260V120a110 110 0 0 1 220 0v140"/><path d="M50 260V125a70 70 0 0 1 140 0v135"/><path d="M90 260V130a30 30 0 0 1 60 0v130"/></svg>
    <div class="relative flex flex-col items-start gap-8 p-10 md:flex-row md:items-end md:justify-between md:p-16">
      <h2 class="font-display max-w-2xl text-5xl md:text-7xl">Transparansi seharusnya bisa diakses <em class="text-butter">semua orang.</em></h2>
      <a href="{{ route('transparansi') }}" class="btn btn-copper px-8 py-4 text-[15px]" data-magnet>Explore Financial Records <span class="arr">→</span></a>
    </div>
  </div>
=======
<section class="dev-wrap dev-section">
  <div class="dev-section-heading">
    <div><p class="dev-kicker">03 / CATATAN</p><h2>Laporan terbaru</h2></div>
    <a href="{{ route('laporan.index') }}">Buka daftar laporan →</a>
  </div>
  <div class="dev-table-wrap">
    <table class="dev-table">
      <thead><tr><th>Referensi</th><th>Judul laporan</th><th>Sektor</th><th>Jumlah</th><th>Tanggal</th></tr></thead>
      <tbody>
      @forelse($recent as $report)
        <tr>
          <td><a href="{{ route('laporan.show', $report) }}">{{ $report->reference }}</a></td>
          <td>{{ $report->title }}</td><td>{{ $report->sector->sector_name }}</td>
          <td>@rupiah($report->amount)</td><td>{{ \App\Support\Fmt::date($report->created_at) }}</td>
        </tr>
      @empty
        <tr><td colspan="5">Belum ada laporan terverifikasi.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</section>

<section class="dev-band">
 <div class="dev-wrap dev-section dev-two-col">
   <div><p class="dev-kicker">04 / CARA KERJA</p><h2>Bagaimana FundFlow bekerja?</h2><p>Data pengeluaran dicatat oleh staf, diperiksa oleh admin, lalu ditampilkan kepada publik setelah dinyatakan terverifikasi.</p></div>
   <ol class="dev-steps">
     <li><b>01. Pencatatan</b><span>Staf mengirim laporan dan dokumen pendukung.</span></li>
     <li><b>02. Pemeriksaan</b><span>Admin memeriksa data dan bukti yang diunggah.</span></li>
     <li><b>03. Publikasi</b><span>Laporan yang disetujui dapat dilihat oleh mahasiswa dan publik.</span></li>
   </ol>
 </div>
</section>

<section class="dev-wrap dev-section dev-last">
  <div><p class="dev-kicker">05 / PARTISIPASI</p><h2>Transparansi membutuhkan partisipasi.</h2><p>Mahasiswa dapat melihat laporan pengeluaran dan memberikan ulasan fasilitas kampus melalui FundFlow.</p></div>
  <a href="{{ route('transparansi') }}" class="dev-button">Mulai menjelajah</a>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
</section>
@endsection
