@extends('layouts.panel')
@section('title', 'Detail Ulasan')
@section('eyebrow', 'Mahasiswa')
@section('heading', 'Detail ulasan')
@section('content')
<div class="card max-w-2xl space-y-4 p-6">
  <div class="flex items-center justify-between"><p class="font-display text-3xl text-forest">{{ $review->sector->sector_name }}</p><x-stamp :status="$review->status"/></div>
  <p class="font-semibold text-copper">{{ str_repeat('★', $review->rating) }}<span class="text-line">{{ str_repeat('★', 5 - $review->rating) }}</span> <span class="text-sm text-muted">({{ $review->rating }}/5)</span></p>
  <blockquote>{{ $review->review_comment }}</blockquote>
  <p class="text-sm text-muted">Dikirim {{ \App\Support\Fmt::date($review->created_at, 'd M Y, H:i') }}</p>
  @if($review->status === 'pending')<p class="rounded-2xl border border-pending p-3 text-sm">Ulasan Anda menunggu moderasi sebelum dipublikasikan.</p>@endif
  @if($review->status === 'rejected')<p class="rounded-2xl border border-rejected p-3 text-sm"><b>Alasan penolakan:</b> {{ $review->moderation_reason ?: 'Tidak dicantumkan.' }}</p>@endif
  <a href="{{ route('student.ulasan.saya') }}" class="btn btn-ghost btn-sm">← Kembali</a>
</div>
@endsection
