@extends('layouts.panel')
<<<<<<< HEAD
@section('title', 'Moderasi Ulasan')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Moderasi ulasan')
=======
@section('title', 'Ulasan Masuk')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Ulasan masuk')
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
@section('content')
<div class="mb-5 flex gap-2 text-sm">@foreach(['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','all'=>'Semua'] as $k=>$v)<a href="{{ route('admin.ulasan', ['status'=>$k]) }}" class="rounded-full border px-3 py-1.5 {{ $status===$k ? 'border-forest bg-forest text-cream' : 'border-line bg-cream' }}">{{ $v }}</a>@endforeach</div>
@error('status')<p class="field-err mb-3">{{ $message }}</p>@enderror
@if($reviews->isEmpty())<x-empty title="Tidak ada ulasan pada kategori ini."/>
@else<div class="space-y-4">@foreach($reviews as $rv)
<article class="card p-5" x-data="{ rejecting:false, reason:'' }">
  <div class="flex flex-wrap items-center justify-between gap-2"><p class="text-sm"><b>{{ $rv->sector->sector_name }}</b> · {{ $rv->user->name }} · {{ \App\Support\Fmt::date($rv->created_at) }}</p><x-stamp :status="$rv->status"/></div>
  <p class="mt-2 font-semibold text-copper">{{ str_repeat('★', $rv->rating) }}<span class="text-line">{{ str_repeat('★', 5-$rv->rating) }}</span></p>
  <p class="mt-1">{{ $rv->review_comment }}</p>
  @if($rv->moderation_reason)<p class="mt-2 text-sm text-muted">Alasan moderasi: {{ $rv->moderation_reason }}</p>@endif
  @if($rv->status==='pending')
<<<<<<< HEAD
  <div class="mt-4 flex flex-wrap items-start gap-2">
    <form method="POST" action="{{ route('admin.ulasan.moderate', $rv) }}">@csrf<input type="hidden" name="decision" value="approved"><button class="btn btn-primary btn-sm">Setujui</button></form>
    <button type="button" class="btn btn-danger btn-sm" @click="rejecting=!rejecting">Tolak…</button>
    <form x-show="rejecting" x-cloak method="POST" action="{{ route('admin.ulasan.moderate', $rv) }}" class="flex w-full gap-2 sm:w-auto sm:flex-1">@csrf<input type="hidden" name="decision" value="rejected"><label class="sr-only" for="r{{ $rv->id }}">Alasan</label><input id="r{{ $rv->id }}" name="reason" x-model="reason" class="input" placeholder="Alasan penolakan" required><button class="btn btn-danger btn-sm" :disabled="reason.length<3">Kirim</button></form></div>
=======
  <div class="mt-4 rounded-lg border border-dashed border-line bg-cream/60 p-3">
    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Tahap pengembangan</p>
    <p class="mt-1 text-sm text-muted">Fitur persetujuan dan penolakan ulasan belum diaktifkan pada checkpoint ini. Data ulasan sudah dapat ditampilkan, tetapi keputusan moderasi masih dikerjakan.</p>
  </div>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  @endif
</article>@endforeach</div><div class="mt-4">{{ $reviews->links() }}</div>@endif
@endsection
