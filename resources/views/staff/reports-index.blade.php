@extends('layouts.panel')
@section('title', 'Pengeluaran Saya')
@section('eyebrow', 'Staf kampus')
@section('heading', 'Pengeluaran saya')
@section('content')
<form method="GET" x-data="autoFilter()" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
  <div class="md:col-span-5"><label class="label" for="q">Cari</label><input id="q" name="q" type="search" value="{{ request('q') }}" class="input" @input="go($root)"></div>
  <div class="md:col-span-3"><label class="label" for="status">Status</label><select id="status" name="status" class="input" @change="$root.requestSubmit()"><option value="">Semua</option>@foreach(['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="md:col-span-3"><label class="label" for="sort">Urutkan</label><select id="sort" name="sort" class="input" @change="$root.requestSubmit()">@foreach(['newest'=>'Terbaru','oldest'=>'Terlama','amount_desc'=>'Nominal tertinggi','amount_asc'=>'Nominal terendah'] as $k=>$v)<option value="{{ $k }}" @selected(request('sort','newest')==$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="flex items-end md:col-span-1"><a class="btn btn-ghost btn-sm w-full" href="{{ route('staff.laporan.index') }}">Reset</a></div>
</form>
@if($reports->isEmpty())<x-empty title="Tidak ada laporan." text="Belum ada pengajuan atau tidak ada yang cocok dengan filter."><a href="{{ route('staff.laporan.create') }}" class="btn btn-primary btn-sm mt-4">Buat laporan</a></x-empty>
@else<div class="card overflow-x-auto"><table class="ledger"><thead><tr><th>Ref</th><th>Judul</th><th>Sektor</th><th class="r">Nominal</th><th>Diajukan</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($reports as $r)<tr><td class="num font-semibold">{{ $r->reference }}</td><td class="min-w-[14rem]">{{ $r->title }}</td><td>{{ $r->sector->sector_name }}</td><td class="num r">@rupiah($r->amount)</td><td class="whitespace-nowrap">{{ \App\Support\Fmt::date($r->created_at) }}</td><td><x-stamp :status="$r->status"/></td>
<<<<<<< HEAD
<td class="whitespace-nowrap"><a class="font-semibold text-forest underline" href="{{ route('staff.laporan.show', $r) }}">Detail</a>@can('update', $r) · <a class="font-semibold text-copper underline" href="{{ route('staff.laporan.edit', $r) }}">{{ $r->status==='rejected' ? 'Perbaiki' : 'Ubah' }}</a>@endcan</td></tr>@endforeach</tbody></table></div>
=======
<td class="whitespace-nowrap"><a class="font-semibold text-forest underline" href="{{ route('staff.laporan.show', $r) }}">Detail</a></td></tr>@endforeach</tbody></table></div>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
<div class="mt-4">{{ $reports->links() }}</div>@endif
@endsection
