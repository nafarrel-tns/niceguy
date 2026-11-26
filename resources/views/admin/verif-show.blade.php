@extends('layouts.panel')
@section('title', $report->reference)
@section('eyebrow', 'Admin / Auditor')
@section('heading', $report->title)
@section('content')
<<<<<<< HEAD
<div x-data="{ dlg: null }" @keydown.escape.window="dlg=null" class="grid gap-8 lg:grid-cols-12">
=======
<div class="grid gap-8 lg:grid-cols-12">
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  <div class="lg:col-span-7">@include('partials.evidence', ['report' => $report, 'docUrl' => route('laporan.dokumen', $report)])</div>
  <div class="space-y-4 lg:col-span-5">
    <div class="flex items-center justify-between"><x-stamp :status="$report->status"/><p class="num text-3xl font-semibold text-copper">@rupiah($report->amount)</p></div>
    <dl class="divide-y divide-line border-y border-line text-sm">@foreach([['Referensi',$report->reference],['Sektor',$report->sector->sector_name],['Vendor',$report->vendor_name],['Pengaju',$report->user->name.' ('.$report->user->email.')'],['Diajukan',\App\Support\Fmt::date($report->created_at,'d M Y, H:i')]] as [$k,$v])<div class="flex justify-between gap-4 py-2"><dt class="text-muted">{{ $k }}</dt><dd class="text-right font-semibold">{{ $v }}</dd></div>@endforeach</dl>
<<<<<<< HEAD
    @if($report->status==='pending')
      <div class="flex gap-2"><button type="button" class="btn btn-primary" @click="dlg='approve'">Setujui</button><button type="button" class="btn btn-danger" @click="dlg='reject'">Tolak</button></div>
    @else
      <p class="rounded-2xl border p-3 text-sm {{ $report->status==='verified' ? 'border-verified' : 'border-rejected' }}">
        {{ $report->status==='verified' ? 'Diverifikasi' : 'Ditolak' }} oleh <b>{{ $report->verifier?->name ?? '—' }}</b>@if($report->verified_at) pada {{ \App\Support\Fmt::date($report->verified_at,'d M Y, H:i') }}@endif.
        @if($report->rejection_reason)<br><b>Alasan:</b> {{ $report->rejection_reason }}@endif</p>
    @endif
    @error('status')<p class="field-err">{{ $message }}</p>@enderror
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-ghost btn-sm">← Antrean</a>
  </div>

  <div x-cloak x-show="dlg" class="fixed inset-0 z-[80] flex items-center justify-center bg-deep/60 p-4" x-transition.opacity @click.self="dlg=null">
    <div x-show="dlg==='approve'" role="dialog" aria-modal="true" aria-labelledby="t1" class="card w-full max-w-md p-6">
      <h2 id="t1" class="font-display text-3xl text-forest">Setujui laporan?</h2>
      <p class="mt-2 text-sm">Laporan akan menjadi <b>terverifikasi</b>, tampil di halaman publik, dan nominal <b class="num">@rupiah($report->amount)</b> dihitung ke realisasi sektor {{ $report->sector->sector_name }}. Nama dan waktu verifikasi Anda dicatat.</p>
      <form method="POST" action="{{ route('admin.verifikasi.approve', $report) }}" class="mt-5 flex justify-end gap-2" x-data="{busy:false}" @submit="busy=true">@csrf
        <button type="button" class="btn btn-ghost btn-sm" @click="dlg=null">Batal</button><button class="btn btn-primary btn-sm" :disabled="busy">Ya, setujui</button></form></div>
    <div x-show="dlg==='reject'" role="dialog" aria-modal="true" aria-labelledby="t2" class="card w-full max-w-md p-6">
      <h2 id="t2" class="font-display text-3xl text-forest">Tolak laporan</h2>
      <form method="POST" action="{{ route('admin.verifikasi.reject', $report) }}" class="mt-3 space-y-3" x-data="{busy:false, r:@js(old('reason',''))}" @submit="busy=true">@csrf
        <div><label class="label" for="reason">Alasan penolakan (wajib)</label><textarea id="reason" name="reason" rows="4" x-model="r" class="input @error('reason') err @enderror" required minlength="5" maxlength="500"></textarea>@error('reason')<p class="field-err">{{ $message }}</p>@enderror</div>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-ghost btn-sm" @click="dlg=null">Batal</button><button class="btn btn-danger btn-sm" :disabled="busy || r.length<5">Tolak laporan</button></div></form></div>
  </div>
  @if($errors->has('reason'))<div x-init="dlg='reject'"></div>@endif
=======
    <div class="rounded-2xl border border-dashed border-line bg-cream/60 p-4">
      <p class="text-xs font-semibold uppercase tracking-wide text-muted">Tahap pengembangan</p>
      <p class="mt-1 text-sm text-muted">Pada checkpoint ini auditor sudah dapat melihat daftar dan detail laporan beserta dokumen pendukung. Proses persetujuan dan penolakan laporan masih dalam tahap pengembangan.</p>
    </div>
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-ghost btn-sm">← Kembali ke laporan masuk</a>
  </div>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
</div>
@endsection
