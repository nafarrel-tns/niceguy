@extends('layouts.panel')
@section('title', 'Antrean Verifikasi')
@section('eyebrow', 'Admin / Auditor')
@section('heading', 'Antrean verifikasi')
@section('content')
<form method="GET" x-data="autoFilter()" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
  <div class="md:col-span-4"><label class="label" for="q">Cari judul / vendor / ID</label><input id="q" name="q" type="search" value="{{ request('q') }}" class="input" @input="go($root)"></div>
  <div class="md:col-span-2"><label class="label" for="status">Status</label><select id="status" name="status" class="input" @change="$root.requestSubmit()"><option value="">Semua</option>@foreach(['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="md:col-span-2"><label class="label" for="sector">Sektor</label><select id="sector" name="sector" class="input" @change="$root.requestSubmit()"><option value="">Semua</option>@foreach($sectors as $s)<option value="{{ $s->id }}" @selected(request('sector')==$s->id)>{{ $s->sector_name }}</option>@endforeach</select></div>
  <div class="md:col-span-2"><label class="label" for="from">Diajukan dari</label><input id="from" type="date" name="from" value="{{ request('from') }}" class="input" @change="$root.requestSubmit()"></div>
  <div class="md:col-span-2"><label class="label" for="to">Sampai</label><input id="to" type="date" name="to" value="{{ request('to') }}" class="input" @change="$root.requestSubmit()"></div>
  <div class="md:col-span-2"><label class="label" for="min">Min (Rp)</label><input id="min" type="number" name="min" value="{{ request('min') }}" class="input" @input="go($root)"></div>
  <div class="md:col-span-2"><label class="label" for="max">Maks (Rp)</label><input id="max" type="number" name="max" value="{{ request('max') }}" class="input" @input="go($root)"></div>
  <div class="md:col-span-2"><label class="label" for="sort">Urutkan</label><select id="sort" name="sort" class="input" @change="$root.requestSubmit()">@foreach(['newest'=>'Terbaru','oldest'=>'Terlama','amount_desc'=>'Nominal tertinggi','amount_asc'=>'Nominal terendah'] as $k=>$v)<option value="{{ $k }}" @selected(request('sort','newest')==$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="flex items-end gap-2 md:col-span-4 md:justify-end"><a class="btn btn-ghost btn-sm" href="{{ route('admin.verifikasi.index') }}">Reset</a></div>
</form>
@if($pendingCount)<p class="mb-3 text-sm"><b class="text-pending">{{ $pendingCount }}</b> laporan menunggu verifikasi (ditampilkan paling atas).</p>@endif
@if($reports->isEmpty())<x-empty title="Tidak ada laporan yang cocok." text="Ubah filter pencarian."/>
@else<div class="card overflow-x-auto"><table class="ledger"><thead><tr><th>Ref</th><th>Judul</th><th>Sektor</th><th>Pengaju</th><th class="r">Nominal</th><th>Diajukan</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($reports as $r)<tr class="{{ $r->status==='pending' ? 'is-pending' : '' }}"><td class="num font-semibold">{{ $r->reference }}</td><td class="min-w-[14rem]">{{ $r->title }}</td><td>{{ $r->sector->sector_name }}</td><td>{{ $r->user->name }}</td><td class="num r">@rupiah($r->amount)</td><td class="whitespace-nowrap">{{ \App\Support\Fmt::date($r->created_at) }}</td><td><x-stamp :status="$r->status"/></td><td><a class="font-semibold text-forest underline" href="{{ route('admin.verifikasi.show', $r) }}">{{ $r->status==='pending' ? 'Tinjau' : 'Lihat' }}</a></td></tr>@endforeach</tbody></table></div>
<div class="mt-4">{{ $reports->links() }}</div>@endif
@endsection
