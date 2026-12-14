@extends('layouts.app')
@section('title', 'Cari Lawan')
@section('content')
<h1 class="text-2xl font-bold mb-1">🥅 Cari Lawan</h1>
<p class="text-sm text-gray-600 mb-4">Tim-tim di bawah ini sudah punya lapangan (booking terkonfirmasi) dan butuh lawan sparring. Ajukan tantangan, tunggu dikonfirmasi tuan rumah.</p>

{{-- ===== Jadwal saya yang cari lawan ===== --}}
@if($myMatches->count())
<div class="bg-white rounded shadow p-4 mb-6">
    <h2 class="font-bold mb-2">Jadwal Saya yang Cari Lawan</h2>
    @foreach($myMatches as $m)
        <div class="flex flex-wrap justify-between items-center gap-2 border-t py-2 text-sm">
            <div>{{ $m->field->name }} - {{ $m->booking_date->format('d M Y') }}, {{ $m->timeLabel() }} <span class="text-gray-500">({{ $m->team_name }})</span></div>
            <div class="flex items-center gap-3">
                @if($m->opponent_id)
                    <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">✅ Lawan: {{ $m->opponent_team }}</span>
                @elseif($m->status !== 'confirmed')
                    <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800">Menunggu booking dikonfirmasi</span>
                @elseif($m->pending_count > 0)
                    <span class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">{{ $m->pending_count }} tantangan masuk</span>
                @else
                    <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Belum ada tantangan</span>
                @endif
                <a href="{{ route('booking.show', $m) }}" class="text-brand-700 underline">Kelola</a>
            </div>
        </div>
    @endforeach
</div>
@endif

{{-- ===== Tantangan yang saya kirim ===== --}}
@if($myChallenges->count())
<div class="bg-white rounded shadow p-4 mb-6">
    <h2 class="font-bold mb-2">Tantangan yang Saya Kirim</h2>
    @foreach($myChallenges as $c)
        <div class="flex flex-wrap justify-between items-center gap-2 border-t py-2 text-sm">
            <div>
                vs <b>{{ $c->booking->team_name }}</b> - {{ $c->booking->field->name }},
                {{ $c->booking->booking_date->format('d M Y') }} {{ $c->booking->timeLabel() }}
            </div>
            <div>
                @if($c->status === 'accepted')
                    <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">✅ Diterima</span>
                    <span class="text-gray-600">Hubungi {{ $c->booking->user->name }}: {{ $c->booking->user->phone }}</span>
                @elseif($c->status === 'rejected')
                    <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-800">Ditolak</span>
                @else
                    <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800">⏳ Menunggu jawaban</span>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endif

<h2 class="font-bold mb-3">Tim yang Mencari Lawan</h2>
<div class="grid md:grid-cols-2 gap-4">
@forelse($matches as $m)
    <div class="bg-white rounded shadow p-4">
        <div class="flex justify-between items-start">
            <div>
                <div class="font-bold text-lg">{{ $m->team_name }}</div>
                <div class="text-sm text-gray-500">oleh {{ $m->user->name }}</div>
            </div>
            <span class="text-xs bg-brand-100 text-brand-700 px-2 py-1 rounded">{{ $m->field->name }}</span>
        </div>
        <div class="mt-2 text-sm">📅 {{ $m->booking_date->format('d M Y') }} &nbsp; ⏰ {{ $m->timeLabel() }}</div>
        @if($m->match_note)<div class="mt-1 text-sm text-gray-600">"{{ $m->match_note }}"</div>@endif

        @php $status = $myRequests[$m->id] ?? null; @endphp
        @if($status === 'pending')
            <div class="mt-3 text-sm text-yellow-700">⏳ Tantanganmu menunggu jawaban.</div>
        @elseif($status === 'rejected')
            <div class="mt-3 text-sm text-red-600">Tantanganmu ditolak.</div>
        @elseif($status === 'accepted')
            <div class="mt-3 text-sm text-green-700">✅ Tantanganmu diterima!</div>
        @else
            <details class="mt-3">
                <summary class="cursor-pointer inline-block bg-brand-500 text-white px-4 py-2 rounded text-sm">Ajukan Tantangan</summary>
                <form method="POST" action="{{ route('match.challenge', $m) }}" class="mt-3 space-y-2">
                    @csrf
                    <input name="team_name" placeholder="Nama tim kamu" class="w-full border rounded px-3 py-2 text-sm" required>
                    <input name="message" placeholder="Pesan singkat (opsional)" class="w-full border rounded px-3 py-2 text-sm">
                    <button class="bg-brand-500 text-white px-4 py-2 rounded text-sm">Kirim Tantangan</button>
                </form>
            </details>
        @endif
    </div>
@empty
    <div class="md:col-span-2 bg-white rounded shadow p-8 text-center text-gray-500">
        Belum ada tim yang mencari lawan. Kamu bisa bikin sendiri dengan mencentang <b>"Cari Lawan"</b> saat booking.
    </div>
@endforelse
</div>
<div class="mt-4">{{ $matches->links() }}</div>
@endsection
