@extends('layouts.panel')
@section('title', 'Sektor Fasilitas')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Sektor fasilitas')
@section('content')
<a href="{{ route('admin.sektor.create') }}" class="btn btn-primary btn-sm mb-4">+ Tambah sektor</a>
<div class="card overflow-x-auto"><table class="ledger"><thead><tr><th>Sektor</th><th class="r">Alokasi</th><th class="r">Terverifikasi</th><th class="r">Realisasi</th><th class="r">Laporan</th><th class="r">Ulasan</th><th></th></tr></thead><tbody>
@foreach($sectors as $s)<tr><td class="font-semibold">{{ $s->sector_name }}</td><td class="num r">@rupiah($s->total_allocated_budget)</td><td class="num r">@rupiah($s->verified)</td><td class="num r">@pct($s->realization)</td><td class="num r">{{ $s->reports_count }}</td><td class="num r">{{ $s->reviews_count }}</td>
<td class="whitespace-nowrap"><a class="font-semibold text-forest underline" href="{{ route('admin.sektor.edit', $s) }}">Ubah</a>
@if($s->reports_count + $s->reviews_count === 0) · <form method="POST" action="{{ route('admin.sektor.destroy', $s) }}" class="inline" onsubmit="return confirm('Hapus sektor ini?')">@csrf @method('DELETE')<button class="font-semibold text-rejected underline">Hapus</button></form>@else <span class="text-xs text-muted">· terkunci (ada data terkait)</span>@endif</td></tr>@endforeach</tbody></table></div>
@endsection
