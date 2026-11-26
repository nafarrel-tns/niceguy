{{-- Viewer dokumen. Variabel: $report, $docUrl --}}
@if($report->hasDocument())
<div x-data="evidence()" class="card overflow-hidden rv" data-rv="zoom">
  <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-4 py-2">
    <p class="meta">Dokumen · {{ strtoupper($report->docExtension()) }}</p>
    <div class="flex items-center gap-1">
      @if($report->isImage())
        <button type="button" class="btn btn-ghost btn-sm" @click="z(-.25)" aria-label="Perkecil">−</button>
        <span class="num w-12 text-center text-xs" x-text="Math.round(zoom*100)+'%'"></span>
        <button type="button" class="btn btn-ghost btn-sm" @click="z(.25)" aria-label="Perbesar">+</button>
      @endif
      <button type="button" class="btn btn-ghost btn-sm" @click="fs($refs.view)">Layar penuh</button>
      <a class="btn btn-primary btn-sm" href="{{ $docUrl }}?download=1">Unduh</a>
    </div>
  </div>
  <div x-ref="view" class="max-h-[75vh] overflow-auto bg-paper">
    @if($report->isImage())
      <img src="{{ $docUrl }}" alt="Dokumen pendukung {{ $report->reference }}" loading="lazy" class="mx-auto origin-top transition-transform duration-200" :style="'transform:scale('+zoom+')'">
    @else
      <iframe src="{{ $docUrl }}" title="Pratinjau PDF {{ $report->reference }}" class="h-[70vh] w-full bg-white" loading="lazy"></iframe>
    @endif
  </div>
</div>
@else
<x-empty title="Dokumen belum tersedia" text="Laporan ini belum memiliki berkas pendukung yang dapat ditampilkan."/>
@endif
