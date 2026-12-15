@extends('layouts.app')
@section('title', 'Kelola Booking')
@section('content')
<h1 class="text-2xl font-bold mb-4">Kelola Booking</h1>

<form method="GET" class="bg-white rounded shadow p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div><label class="block text-xs mb-1">Status</label>
        <select name="status" class="border rounded px-3 py-2">
            <option value="">Semua</option>
            @foreach(['pending'=>'Menunggu Pembayaran','verifying'=>'Menunggu Verifikasi','confirmed'=>'Dikonfirmasi','rejected'=>'Ditolak','cancelled'=>'Dibatalkan','expired'=>'Kadaluarsa'] as $k=>$v)
                <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
            @endforeach
        </select></div>
    <div><label class="block text-xs mb-1">Tanggal Main</label>
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-3 py-2"></div>
    <button class="bg-brand-500 text-white px-4 py-2 rounded">Filter</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Kode</th><th class="p-3">Customer</th><th class="p-3">Lapangan</th><th class="p-3">Jadwal</th>
        <th class="p-3">Total</th><th class="p-3">Bukti</th><th class="p-3">Status</th><th class="p-3">Aksi</th>
    </tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr class="border-t align-top">
            <td class="p-3 font-mono">{{ $b->code }}</td>
            <td class="p-3">{{ $b->user->name }}<br><span class="text-xs text-gray-500">{{ $b->user->phone }}</span></td>
            <td class="p-3">{{ $b->field->name }}
                @if($b->addons->count())
                    <div class="text-xs text-blue-700 mt-1">🎽 @foreach($b->addons as $a){{ $a->name }} ×{{ $a->qty }}@if(!$loop->last), @endif @endforeach</div>
                @endif
                @if($b->split_count)<div class="text-xs text-gray-500">🤝 Patungan {{ $b->split_count }} orang</div>@endif
                @if($b->is_open_match)<div class="text-xs text-gray-500">🥅 {{ $b->team_name }} @if($b->opponent_team) vs {{ $b->opponent_team }} @else (cari lawan) @endif</div>@endif
            </td>
            <td class="p-3">{{ $b->booking_date->format('d M Y') }}<br>{{ $b->timeLabel() }}</td>
            <td class="p-3">Rp {{ number_format($b->total_price,0,',','.') }}</td>
            <td class="p-3">@if($b->payment_proof)<a target="_blank" class="text-blue-600 underline" href="{{ url('/bukti-bayar/' . basename($b->payment_proof)) }}">Lihat</a>@else - @endif</td>
            <td class="p-3"><span class="px-2 py-1 rounded text-xs {{ $b->statusColor() }}">{{ $b->statusLabel() }}</span></td>
            <td class="p-3">
                @if($b->status === 'verifying')
                    <form method="POST" action="{{ route('admin.bookings.confirm', $b) }}" class="mb-2">@csrf
                        <button class="bg-green-700 text-white px-3 py-1 rounded text-xs">Konfirmasi</button></form>
                    <form method="POST" action="{{ route('admin.bookings.reject', $b) }}" class="flex gap-1">@csrf
                        <input name="admin_note" placeholder="Alasan" class="border rounded px-2 py-1 text-xs w-24">
                        <button class="bg-red-600 text-white px-3 py-1 rounded text-xs">Tolak</button></form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $bookings->links() }}</div>
@endsection