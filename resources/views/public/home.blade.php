@extends('layouts.app')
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
    </div>
  </div>
</section>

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
</section>
@endsection
