@extends('layouts.panel')
<<<<<<< HEAD
@section('title', $report ? 'Ubah Laporan' : 'Buat Laporan')
@section('eyebrow', 'Staf kampus')
@section('heading', $report ? 'Ubah '.$report->reference : 'Buat laporan pengeluaran')
@section('content')
@php
  $init = ['title'=>old('title',$report->title ?? ''),'sector'=>old('facility_sector_id',$report->facility_sector_id ?? ''),'vendor'=>old('vendor_name',$report->vendor_name ?? ''),'amount'=>old('amount',$report ? (int)$report->amount : ''),'errors'=>$errors->messages()];
  $action = $report ? route('staff.laporan.update', $report) : route('staff.laporan.store');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid max-w-5xl gap-8 lg:grid-cols-12"
      x-data="reportForm(@js($init), @js($sectors->map(fn($s)=>['id'=>$s->id,'name'=>$s->sector_name])->values()), @js($report && $report->hasDocument()))" @submit.prevent="submit($el)">
  @csrf @if($report) @method('PUT') @endif
  @if($report && $report->status==='rejected')<div class="rounded-2xl border border-rejected p-3 text-sm lg:col-span-12"><b>Ditolak:</b> {{ $report->rejection_reason }}. Setelah disimpan, laporan akan diajukan ulang.</div>@endif
=======
@section('title', 'Buat Laporan')
@section('eyebrow', 'Staf kampus')
@section('heading', 'Buat laporan pengeluaran')
@section('content')
@php
  $init = ['title'=>old('title'),'sector'=>old('facility_sector_id'),'vendor'=>old('vendor_name'),'amount'=>old('amount'),'errors'=>$errors->messages()];
  $action = route('staff.laporan.store');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid max-w-5xl gap-8 lg:grid-cols-12"
      x-data="reportForm(@js($init), @js($sectors->map(fn($s)=>['id'=>$s->id,'name'=>$s->sector_name])->values()), @js($report && $report->hasDocument()))" @submit.prevent="submit($el)">
  @csrf
  
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
  <div class="space-y-8 lg:col-span-7">
    <fieldset class="card space-y-4 p-5"><legend class="meta px-1">01 / Informasi pengeluaran</legend>
      <div><label class="label" for="title">Judul</label><input id="title" name="title" x-model="title" class="input" :class="errors.title && 'err'" required><p class="field-err" x-text="errors.title?.[0]"></p></div>
      <div><label class="label" for="facility_sector_id">Sektor fasilitas</label><select id="facility_sector_id" name="facility_sector_id" x-model="sector" class="input" :class="errors.facility_sector_id && 'err'" required><option value="">Pilih sektor…</option>@foreach($sectors as $s)<option value="{{ $s->id }}">{{ $s->sector_name }}</option>@endforeach</select><p class="field-err" x-text="errors.facility_sector_id?.[0]"></p></div>
      <div class="grid gap-4 sm:grid-cols-2"><div><label class="label" for="vendor_name">Vendor</label><input id="vendor_name" name="vendor_name" x-model="vendor" class="input" :class="errors.vendor_name && 'err'" required><p class="field-err" x-text="errors.vendor_name?.[0]"></p></div>
        <div><label class="label" for="amount">Nominal (Rp)</label><input id="amount" name="amount" type="number" min="1" step="1" x-model="amount" class="input num" :class="errors.amount && 'err'" required><p class="field-err" x-text="errors.amount?.[0]"></p></div></div>
    </fieldset>
    <fieldset class="card p-5"><legend class="meta px-1">02 / Dokumen pendukung</legend>
      <div class="mt-2 rounded-3xl border-2 border-dashed p-6 text-center transition-colors" :class="drag ? 'border-copper bg-paper' : 'border-line'" @dragover.prevent="drag=true" @dragleave.prevent="drag=false" @drop.prevent="drop($event)">
        <p class="text-sm">Seret berkas ke sini atau <button type="button" class="font-bold text-forest underline" @click="$refs.input.click()">pilih berkas</button></p>
        <p class="mt-1 text-xs text-muted">PDF, JPG, atau PNG · maks. 5 MB</p>
        <input x-ref="input" type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="sr-only" @change="pick($event.target.files[0])" aria-label="Unggah dokumen pendukung">
      </div>
      <p class="field-err" x-text="fileError || errors.receipt?.[0]" role="alert"></p>
      <div x-show="file || existing" x-cloak class="mt-3 flex items-center gap-3 rounded-2xl border border-line p-3 text-sm">
        <template x-if="preview"><img :src="preview" alt="Pratinjau" class="h-16 w-16 rounded-xl object-cover"></template>
        <span class="flex-1 truncate" x-text="fileLabel"></span>
        <button type="button" x-show="file" class="font-bold text-rejected" @click="remove()">Hapus</button></div>
      <div x-show="busy" x-cloak class="mt-3"><div class="bar-track"><div class="bar-fill" :style="'width:'+progress+'%'"></div></div><p class="num mt-1 text-xs text-muted" x-text="'Mengunggah '+progress+'%'"></p></div>
    </fieldset>
  </div>
  <aside class="lg:col-span-5"><div class="card sticky top-6 space-y-3 p-5"><p class="meta">03 / Tinjau sebelum kirim</p>
    <dl class="divide-y divide-line text-sm">
      @foreach([['Judul','title'],['Sektor','sectorName'],['Vendor','vendor'],['Nominal','amountFmt'],['Dokumen','fileLabel']] as [$k,$v])<div class="flex justify-between gap-4 py-2"><dt class="text-muted">{{ $k }}</dt><dd class="text-right font-semibold" x-text="{{ $v }} || '—'"></dd></div>@endforeach</dl>
    <label class="flex items-start gap-2 text-sm"><input type="checkbox" x-model="confirm" class="mt-1 accent-forest"> Saya menyatakan data dan dokumen ini benar.</label>
<<<<<<< HEAD
    <button type="submit" class="btn btn-primary w-full" :disabled="!confirm || busy"><span x-text="busy ? 'Mengirim…' : '{{ $report ? 'Simpan perubahan' : 'Kirim untuk diverifikasi' }}'"></span></button>
=======
    <button type="submit" class="btn btn-primary w-full" :disabled="!confirm || busy"><span x-text="busy ? 'Mengirim…' : 'Kirim untuk diverifikasi'"></span></button>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    <p class="text-xs text-muted">Status awal selalu “menunggu”. Hanya auditor yang dapat memverifikasi.</p></div></aside>
</form>
@endsection
