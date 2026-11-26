@extends('layouts.panel')
@section('title', $report->reference)
@section('eyebrow', 'Staf kampus')
@section('heading', $report->title)
@section('content')
<div class="grid gap-8 lg:grid-cols-12">
  <div class="lg:col-span-7">@include('partials.evidence', ['report' => $report, 'docUrl' => route('laporan.dokumen', $report)])</div>
  <div class="space-y-4 lg:col-span-5">
    <div class="flex items-center justify-between"><x-stamp :status="$report->status"/><p class="num text-3xl font-semibold text-copper">@rupiah($report->amount)</p></div>
    <dl class="divide-y divide-line border-y border-line text-sm">@foreach([['Referensi',$report->reference],['Sektor',$report->sector->sector_name],['Vendor',$report->vendor_name],['Diajukan',\App\Support\Fmt::date($report->created_at,'d M Y, H:i')]] as [$k,$v])<div class="flex justify-between py-2"><dt class="text-muted">{{ $k }}</dt><dd class="font-semibold">{{ $v }}</dd></div>@endforeach</dl>
    @if($report->status==='pending')<p class="rounded-2xl border border-pending p-3 text-sm">Laporan Anda menunggu tinjauan auditor.</p>@endif
    @if($report->status==='verified')<p class="rounded-2xl border border-verified p-3 text-sm">Diverifikasi {{ \App\Support\Fmt::date($report->verified_at,'d M Y, H:i') }}@if($report->verifier) oleh {{ $report->verifier->name }}@endif. Laporan terverifikasi tidak dapat diubah.</p>@endif
<<<<<<< HEAD
    @if($report->status==='rejected')<p class="rounded-2xl border border-rejected p-3 text-sm"><b>Alasan penolakan:</b> {{ $report->rejection_reason }}</p>@endif
    <div class="flex gap-2">@can('update', $report)<a href="{{ route('staff.laporan.edit', $report) }}" class="btn btn-copper btn-sm">{{ $report->status==='rejected' ? 'Perbaiki & ajukan ulang' : 'Ubah' }}</a>@endcan<a href="{{ route('staff.laporan.index') }}" class="btn btn-ghost btn-sm">← Daftar</a></div>
=======
    @if($report->status==='rejected')<p class="rounded-2xl border border-rejected p-3 text-sm"><b>Catatan:</b> laporan ini ditandai ditolak pada data demonstrasi. Fitur perbaikan dan pengajuan ulang masih dalam pengembangan.</p>@endif
    <div class="flex gap-2"><a href="{{ route('staff.laporan.index') }}" class="btn btn-ghost btn-sm">← Daftar</a></div>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  </div>
</div>
@endsection
