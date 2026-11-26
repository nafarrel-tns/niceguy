@extends('layouts.app')
@section('title', $report->reference.' — '.$report->title)
@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
<<<<<<< HEAD
  <a href="{{ route('laporan.index') }}" class="text-sm font-semibold text-forest hover:text-copper">← Kembali ke arsip laporan</a>
=======
  <a href="{{ route('transparansi') }}" class="text-sm font-semibold text-forest hover:text-copper">← Kembali ke arsip</a>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  <header class="mt-4 grid gap-6 border-b border-line pb-6 lg:grid-cols-12">
    <div class="lg:col-span-8"><p class="num meta">{{ $report->reference }} · {{ $report->sector->sector_name }}</p>
      <h1 class="rv font-display mt-2 text-4xl text-forest md:text-6xl">{{ $report->title }}</h1></div>
    <div class="lg:col-span-4 lg:text-right"><x-stamp status="verified" class="mb-3"/><p class="num text-4xl font-semibold text-copper">@rupiah($report->amount)</p></div>
  </header>
  <div class="mt-8 grid gap-10 lg:grid-cols-12">
    <div class="lg:col-span-7">@include('partials.evidence', ['report' => $report, 'docUrl' => route('laporan.dokumen', $report)])</div>
    <div class="space-y-8 lg:col-span-5">
      <section><p class="meta mb-2">Informasi keuangan</p>
        <dl class="divide-y divide-line border-y border-line text-sm">
          @foreach([['Vendor',$report->vendor_name],['Tanggal pengajuan',\App\Support\Fmt::date($report->created_at)],['Tanggal verifikasi',\App\Support\Fmt::date($report->verified_at,'d M Y, H:i')],['Alokasi sektor',\App\Support\Fmt::rupiah($sector->total_allocated_budget)],['Realisasi sektor',\App\Support\Fmt::pct($sector->realization)],['Status','Terverifikasi']] as [$k,$v])
          <div class="flex justify-between gap-4 py-2"><dt class="text-muted">{{ $k }}</dt><dd class="num text-right font-semibold">{{ $v }}</dd></div>@endforeach</dl></section>
      <section><p class="meta mb-2">Informasi verifikasi</p>
        <div class="card p-4 text-sm"><x-stamp status="verified"/><p class="mt-3">Diverifikasi pada <b class="num">{{ \App\Support\Fmt::date($report->verified_at, 'd M Y, H:i') }}</b>@if($report->verifier) oleh <b>{{ $report->verifier->name }}</b>@endif.</p></div></section>
      <section><p class="meta mb-2">Pengeluaran terverifikasi lain di sektor ini</p>
        @forelse($related as $r)<a href="{{ route('laporan.show', $r) }}" class="flex items-center justify-between gap-3 border-b border-line py-2 text-sm hover:text-copper"><span class="truncate">{{ $r->title }}</span><span class="num shrink-0">@rupiah($r->amount)</span></a>
        @empty <p class="text-sm text-muted">Belum ada catatan lain.</p>@endforelse
        <a href="{{ route('sektor.show', $sector) }}" class="btn btn-ghost btn-sm mt-4">Lihat sektor {{ $sector->sector_name }} →</a></section>
    </div>
  </div>
</div>
@endsection
