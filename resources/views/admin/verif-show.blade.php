@extends('layouts.panel')
@section('title', $report->reference)
@section('eyebrow', 'Admin / Auditor')
@section('heading', $report->title)
@section('content')
<div class="grid gap-8 lg:grid-cols-12">
  <div class="lg:col-span-7">@include('partials.evidence', ['report' => $report, 'docUrl' => route('laporan.dokumen', $report)])</div>
  <div class="space-y-4 lg:col-span-5">
    <div class="flex items-center justify-between"><x-stamp :status="$report->status"/><p class="num text-3xl font-semibold text-copper">@rupiah($report->amount)</p></div>
    <dl class="divide-y divide-line border-y border-line text-sm">@foreach([['Referensi',$report->reference],['Sektor',$report->sector->sector_name],['Vendor',$report->vendor_name],['Pengaju',$report->user->name.' ('.$report->user->email.')'],['Diajukan',\App\Support\Fmt::date($report->created_at,'d M Y, H:i')]] as [$k,$v])<div class="flex justify-between gap-4 py-2"><dt class="text-muted">{{ $k }}</dt><dd class="text-right font-semibold">{{ $v }}</dd></div>@endforeach</dl>
    <div class="rounded-2xl border border-dashed border-line bg-cream/60 p-4">
      <p class="text-xs font-semibold uppercase tracking-wide text-muted">Tahap pengembangan</p>
      <p class="mt-1 text-sm text-muted">Pada checkpoint ini auditor sudah dapat melihat daftar dan detail laporan beserta dokumen pendukung. Proses persetujuan dan penolakan laporan masih dalam tahap pengembangan.</p>
    </div>
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-ghost btn-sm">← Kembali ke laporan masuk</a>
  </div>
</div>
@endsection
