@extends('layouts.app')
@section('title', 'Member')
@section('content')
@php
    $badge = ['Bronze'=>'bg-orange-100 text-orange-800','Silver'=>'bg-gray-200 text-gray-800','Gold'=>'bg-yellow-100 text-yellow-800'][$tier];
    $progress = $next ? min(100, round(($user->lifetime_points / $next['target']) * 100)) : 100;
@endphp
<h1 class="text-2xl font-bold mb-4">⭐ Member Five Arena</h1>

<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Saldo Poin</div>
        <div class="text-3xl font-bold text-brand-700">{{ number_format($user->points) }}</div>
        <div class="text-xs text-gray-500">= Rp {{ number_format($user->points * \App\Services\LoyaltyService::POINT_VALUE,0,',','.') }} potongan</div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Tier Kamu</div>
        <span class="inline-block mt-1 px-3 py-1 rounded font-bold {{ $badge }}">{{ $tier }}</span>
        <div class="text-xs text-gray-500 mt-1">Bonus poin {{ $multiplier }}×</div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Menuju tier berikutnya</div>
        @if($next)
            <div class="text-sm mt-1">{{ number_format($next['remaining']) }} poin lagi ke <b>{{ $next['name'] }}</b></div>
            <div class="w-full bg-gray-200 rounded h-2 mt-2"><div class="bg-brand-500 h-2 rounded" style="width: {{ $progress }}%"></div></div>
        @else
            <div class="text-sm mt-1">Kamu sudah di tier tertinggi 🎉</div>
        @endif
    </div>
</div>

<div class="bg-white rounded shadow p-4 mb-6 text-sm">
    <h2 class="font-bold mb-2">Cara kerja poin</h2>
    <ul class="list-disc ml-5 space-y-1 text-gray-700">
        <li>Dapat <b>1 poin tiap Rp 10.000</b> total bayar, dikali bonus tier, setelah booking dikonfirmasi admin.</li>
        <li>Tier: Bronze (0) ➜ Silver (500 poin, bonus 1,5×) ➜ Gold (1.500 poin, bonus 2×).</li>
        <li>Tukar poin saat booking: <b>1 poin = Rp 100</b>, maksimal potongan 50% dari total.</li>
        <li>Booking batal / ditolak / kadaluarsa: poin terpakai dikembalikan, poin hadiah ditarik.</li>
    </ul>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Waktu</th><th class="p-3">Keterangan</th><th class="p-3 text-right">Poin</th></tr></thead>
    <tbody>
    @forelse($transactions as $t)
        <tr class="border-t">
            <td class="p-3">{{ $t->created_at->format('d M Y H:i') }}</td>
            <td class="p-3">{{ $t->description }}</td>
            <td class="p-3 text-right font-semibold {{ $t->points >= 0 ? 'text-green-700' : 'text-red-600' }}">{{ $t->points >= 0 ? '+' : '' }}{{ number_format($t->points) }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="p-6 text-center text-gray-500">Belum ada riwayat poin.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
