@extends('layouts.app')
@section('title', 'Booking Saya')
@section('content')
<h1 class="text-2xl font-bold mb-4">Riwayat Booking</h1>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Kode</th><th class="p-3">Lapangan</th><th class="p-3">Tanggal</th>
        <th class="p-3">Jam</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3"></th>
    </tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr class="border-t">
            <td class="p-3 font-mono">{{ $b->code }}
                @if($b->split_count)<span title="Patungan">🤝</span>@endif
                @if($b->is_open_match)<span title="Cari lawan">🥅</span>@endif
            </td>
            <td class="p-3">{{ $b->field->name }}</td>
            <td class="p-3">{{ $b->booking_date->format('d M Y') }}</td>
            <td class="p-3">{{ $b->timeLabel() }}</td>
            <td class="p-3">Rp {{ number_format($b->total_price,0,',','.') }}</td>
            <td class="p-3"><span class="px-2 py-1 rounded text-xs {{ $b->statusColor() }}">{{ $b->statusLabel() }}</span>
                @if($b->opponent_team)<div class="text-xs text-green-700 mt-1">🥅 vs {{ $b->opponent_team }}</div>@endif
            </td>
            <td class="p-3"><a href="{{ route('booking.show', $b) }}" class="text-brand-700 underline">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="p-6 text-center text-gray-500">Belum ada booking.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $bookings->links() }}</div>

@if($joined->count())
<h2 class="text-xl font-bold mt-8 mb-3">🤝 Patungan yang Saya Ikuti</h2>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Host</th><th class="p-3">Lapangan</th><th class="p-3">Jadwal</th>
        <th class="p-3">Iuran</th><th class="p-3">Status Iuran</th><th class="p-3">Booking</th>
    </tr></thead>
    <tbody>
    @foreach($joined as $p)
        <tr class="border-t">
            <td class="p-3">{{ $p->booking->user->name }}</td>
            <td class="p-3">{{ $p->booking->field->name }}</td>
            <td class="p-3">{{ $p->booking->booking_date->format('d M Y') }}, {{ $p->booking->timeLabel() }}</td>
            <td class="p-3">Rp {{ number_format($p->share_amount,0,',','.') }}</td>
            <td class="p-3">{!! $p->is_paid ? '<span class="text-green-700">Lunas</span>' : '<span class="text-yellow-700">Belum bayar</span>' !!}</td>
            <td class="p-3"><span class="px-2 py-1 rounded text-xs {{ $p->booking->statusColor() }}">{{ $p->booking->statusLabel() }}</span></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endif
@endsection
