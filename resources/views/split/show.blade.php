@extends('layouts.app')
@section('title', 'Undangan Patungan')
@section('content')
<div class="max-w-lg mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold">🤝 Ajakan Patungan Futsal</h1>
    <p class="text-sm text-gray-600 mt-1">{{ $booking->user->name }} mengajak kamu main bareng!</p>

    <dl class="mt-4 grid grid-cols-2 gap-y-2 text-sm">
        <dt class="text-gray-500">Lapangan</dt><dd>{{ $booking->field->name }} ({{ $booking->field->floor_type }})</dd>
        <dt class="text-gray-500">Tanggal</dt><dd>{{ $booking->booking_date->format('d M Y') }}</dd>
        <dt class="text-gray-500">Jam</dt><dd>{{ $booking->timeLabel() }}</dd>
        <dt class="text-gray-500">Total booking</dt><dd>Rp {{ number_format($booking->total_price,0,',','.') }}</dd>
        <dt class="text-gray-500">Iuran kamu</dt><dd class="font-bold text-brand-700">Rp {{ number_format($booking->shareAmount(),0,',','.') }}</dd>
        <dt class="text-gray-500">Slot tersisa</dt><dd>{{ $booking->slotsLeft() }} dari {{ $booking->split_count - 1 }}</dd>
    </dl>

    @if($isHost)
        <p class="mt-5 text-sm text-blue-700">Ini booking milikmu. Bagikan link halaman ini ke teman-temanmu.</p>
        <a href="{{ route('booking.show', $booking) }}" class="inline-block mt-2 text-brand-700 underline text-sm">Kelola patungan</a>
    @elseif($joined)
        <div class="mt-5 p-3 bg-green-50 border border-green-200 rounded text-sm">
            ✅ Kamu sudah bergabung. Bayar iuran <b>Rp {{ number_format($booking->shareAmount(),0,',','.') }}</b> ke {{ $booking->user->name }} ({{ $booking->user->phone }}).
        </div>
    @elseif(!$booking->isJoinable())
        <p class="mt-5 text-sm text-red-600">Patungan ini sudah tidak aktif (booking batal / kadaluarsa / sudah lewat).</p>
    @elseif($booking->slotsLeft() < 1)
        <p class="mt-5 text-sm text-red-600">Maaf, slot patungan sudah penuh.</p>
    @else
        <form method="POST" action="{{ route('split.join', $booking->split_code) }}" class="mt-5">
            @csrf
            <button class="w-full bg-brand-500 text-white py-2 rounded hover:bg-brand-600">Gabung Patungan</button>
        </form>
        <p class="text-xs text-gray-500 mt-2">Iuran dibayar langsung ke pembuat booking.</p>
    @endif
</div>
@endsection
