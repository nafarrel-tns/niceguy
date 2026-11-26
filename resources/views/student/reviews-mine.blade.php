@extends('layouts.panel')
@section('title', 'Ulasan Saya')
@section('eyebrow', 'Mahasiswa')
@section('heading', 'Ulasan saya')
@section('content')
@if($reviews->isEmpty())<x-empty title="Anda belum menulis ulasan." text="Pilih sektor fasilitas dan bagikan pengalaman Anda."><a href="{{ route('student.ulasan') }}" class="btn btn-primary btn-sm mt-4">Tulis ulasan</a></x-empty>
@else<div class="card overflow-x-auto"><table class="ledger"><thead><tr><th>Sektor</th><th>Rating</th><th>Ulasan</th><th>Dikirim</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($reviews as $rv)<tr><td>{{ $rv->sector->sector_name }}</td><td class="num">{{ $rv->rating }} ★</td><td class="min-w-[14rem]">{{ \Illuminate\Support\Str::limit($rv->review_comment, 90) }}</td><td class="whitespace-nowrap">{{ \App\Support\Fmt::date($rv->created_at) }}</td><td><x-stamp :status="$rv->status"/></td><td><a class="font-semibold text-forest underline" href="{{ route('student.ulasan.show', $rv) }}">Detail</a></td></tr>@endforeach</tbody></table></div>
<div class="mt-4">{{ $reviews->links() }}</div>@endif
@endsection
