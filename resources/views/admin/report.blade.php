@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<h1 class="text-2xl font-bold mb-4">Laporan Pendapatan</h1>

<form method="GET" class="bg-white rounded shadow p-4 mb-4 flex flex-wrap gap-3 items-end print:hidden">
    <div><label class="block text-xs mb-1">Dari</label><input type="date" name="from" value="{{ $from }}" class="border rounded px-3 py-2"></div>
    <div><label class="block text-xs mb-1">Sampai</label><input type="date" name="to" value="{{ $to }}" class="border rounded px-3 py-2"></div>
    <button class="bg-brand-500 text-white px-4 py-2 rounded">Tampilkan</button>
    <button type="button" onclick="window.print()" class="border px-4 py-2 rounded">Cetak / Simpan PDF</button>
</form>

<div class="grid md:grid-cols-3 gap-4 mb-4">
    <div class="bg-white rounded shadow p-4"><div class="text-sm text-gray-500">Total Booking</div><div class="text-2xl font-bold">{{ $bookings->count() }}</div></div>
    <div class="bg-white rounded shadow p-4 md:col-span-2"><div class="text-sm text-gray-500">Total Pendapatan</div><div class="text-2xl font-bold text-brand-700">Rp {{ number_format($total,0,',','.') }}</div></div>
</div>

<div class="bg-white rounded shadow p-4 mb-4">
    <h2 class="font-bold mb-2">Per Lapangan</h2>
    @foreach($perField as $name => $row)
        <div class="flex justify-between border-b py-1 text-sm"><span>{{ $name }} ({{ $row['count'] }}x)</span><b>Rp {{ number_format($row['revenue'],0,',','.') }}</b></div>
    @endforeach
</div>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Tanggal</th><th class="p-3">Jam</th><th class="p-3">Lapangan</th><th class="p-3">Customer</th><th class="p-3">Kode</th><th class="p-3 text-right">Total</th></tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr class="border-t">
            <td class="p-3">{{ $b->booking_date->format('d M Y') }}</td><td class="p-3">{{ $b->timeLabel() }}</td>
            <td class="p-3">{{ $b->field->name }}</td><td class="p-3">{{ $b->user->name }}</td>
            <td class="p-3 font-mono">{{ $b->code }}</td><td class="p-3 text-right">Rp {{ number_format($b->total_price,0,',','.') }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
