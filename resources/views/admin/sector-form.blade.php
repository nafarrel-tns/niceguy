@extends('layouts.panel')
@section('title', $sector ? 'Ubah Sektor' : 'Tambah Sektor')
@section('eyebrow', 'Admin / Auditor')
@section('heading', $sector ? 'Ubah '.$sector->sector_name : 'Tambah sektor')
@section('content')
<div class="grid gap-8 lg:grid-cols-2">
<form method="POST" action="{{ $sector ? route('admin.sektor.update', $sector) : route('admin.sektor.store') }}" class="card space-y-4 p-6" x-data="{busy:false}" @submit="busy=true">
  @csrf @if($sector) @method('PUT') @endif
  <div><label class="label" for="sector_name">Nama sektor</label><input id="sector_name" name="sector_name" value="{{ old('sector_name', $sector->sector_name ?? '') }}" class="input @error('sector_name') err @enderror" required>@error('sector_name')<p class="field-err">{{ $message }}</p>@enderror</div>
  <div><label class="label" for="description">Deskripsi</label><textarea id="description" name="description" rows="3" class="input">{{ old('description', $sector->description ?? '') }}</textarea></div>
  <div><label class="label" for="b">Alokasi anggaran (Rp)</label><input id="b" name="total_allocated_budget" type="number" min="0" step="1" value="{{ old('total_allocated_budget', $sector ? (int) $sector->total_allocated_budget : 0) }}" class="input num @error('total_allocated_budget') err @enderror" required>@error('total_allocated_budget')<p class="field-err">{{ $message }}</p>@enderror</div>
  <div class="flex gap-2"><button class="btn btn-primary" :disabled="busy">Simpan</button><a href="{{ route('admin.sektor.index') }}" class="btn btn-ghost">Batal</a></div>
</form>
@if($sector)<div><p class="meta mb-2">Laporan terkait ({{ $sector->reports_count }})</p>
  @forelse($reports as $r)<a href="{{ route('admin.verifikasi.show', $r) }}" class="flex items-center justify-between gap-2 border-b border-line py-2 text-sm hover:text-copper"><span class="truncate">{{ $r->reference }} · {{ $r->title }}</span><x-stamp :status="$r->status"/></a>@empty<p class="text-sm text-muted">Belum ada.</p>@endforelse
  <p class="meta mb-2 mt-6">Ulasan terkait ({{ $sector->reviews_count }})</p>
  @forelse($reviews as $rv)<div class="flex items-center justify-between gap-2 border-b border-line py-2 text-sm"><span class="truncate">{{ $rv->rating }}★ · {{ \Illuminate\Support\Str::limit($rv->review_comment, 50) }}</span><x-stamp :status="$rv->status"/></div>@empty<p class="text-sm text-muted">Belum ada.</p>@endforelse</div>@endif
</div>
@endsection
