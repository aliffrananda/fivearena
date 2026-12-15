@extends('layouts.app')
@section('title', 'Detail Booking')
@section('content')
@php
    $joinUrl = $booking->split_code ? route('split.show', $booking->split_code) : null;
    $waText = $joinUrl ? urlencode("Ayo patungan futsal di Five Arena! {$booking->field->name}, {$booking->booking_date->format('d M Y')} jam {$booking->timeLabel()}. Iuran Rp ".number_format($booking->shareAmount(),0,',','.')." per orang. Gabung di: {$joinUrl}") : null;
    $paidCount = $booking->participants->where('is_paid', true)->count() + 1; // host dihitung lunas
@endphp
<div class="max-w-3xl mx-auto space-y-6">

    {{-- ===== Detail & rincian harga ===== --}}
    <div class="bg-white rounded shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold">Booking {{ $booking->code }}</h1>
                <span class="inline-block mt-1 px-2 py-1 rounded text-xs {{ $booking->statusColor() }}">{{ $booking->statusLabel() }}</span>
            </div>
            <a href="{{ route('booking.index') }}" class="text-sm text-brand-700 underline">&larr; Kembali</a>
        </div>

        <dl class="mt-4 grid grid-cols-2 gap-y-2 text-sm">
            <dt class="text-gray-500">Lapangan</dt><dd>{{ $booking->field->name }} ({{ $booking->field->floor_type }})</dd>
            <dt class="text-gray-500">Tanggal</dt><dd>{{ $booking->booking_date->format('d M Y') }}</dd>
            <dt class="text-gray-500">Jam</dt><dd>{{ $booking->timeLabel() }}</dd>
            @if($booking->admin_note)
                <dt class="text-gray-500">Catatan Admin</dt><dd>{{ $booking->admin_note }}</dd>
            @endif
        </dl>

        <table class="w-full text-sm mt-4 border-t">
            <tr><td class="py-1">Sewa lapangan</td><td class="text-right">Rp {{ number_format($booking->field_price,0,',','.') }}</td></tr>
            @foreach($booking->addons as $a)
                <tr><td class="py-1">{{ $a->name }} Ã— {{ $a->qty }}</td><td class="text-right">Rp {{ number_format($a->subtotal,0,',','.') }}</td></tr>
            @endforeach
            @if($booking->discount > 0)
                <tr class="text-green-700"><td class="py-1">Diskon poin ({{ number_format($booking->points_used) }} poin)</td><td class="text-right">- Rp {{ number_format($booking->discount,0,',','.') }}</td></tr>
            @endif
            <tr class="border-t font-bold"><td class="py-2">Total</td><td class="text-right">Rp {{ number_format($booking->total_price,0,',','.') }}</td></tr>
        </table>

        @if($booking->points_earned > 0)
            <p class="mt-2 text-sm text-green-700">ðŸŽ‰ Kamu mendapat <b>+{{ number_format($booking->points_earned) }} poin</b> dari booking ini.</p>
        @endif
    </div>

    {{-- ===== Pembayaran ===== --}}
    @if($booking->status === 'pending' || $booking->payment_proof)
    <div class="bg-white rounded shadow p-6">
        @if($booking->status === 'pending')
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded text-sm">
                <p class="font-semibold">Silakan transfer Rp {{ number_format($booking->total_price,0,',','.') }} ke:</p>
                <p>Bank BCA 1234567890 a.n. Five Arena (atau QRIS di kasir)</p>
                <p class="mt-1">Batas pembayaran: <b>{{ $booking->expiresAt()->format('d M Y H:i') }}</b></p>
            </div>
            <form method="POST" action="{{ route('booking.pay', $booking) }}" enctype="multipart/form-data" class="mt-4">
                @csrf
                <label class="block text-sm mb-1">Upload Bukti Pembayaran (JPG/PNG, maks 2MB)</label>
                <input type="file" name="payment_proof" accept="image/*" class="block w-full border rounded p-2" required>
                <button class="mt-3 bg-brand-500 text-white px-5 py-2 rounded hover:bg-brand-600">Kirim Bukti Bayar</button>
            </form>
        @endif
        @if($booking->payment_proof)
            <div class="mt-4">
                <p class="text-sm font-semibold mb-1">Bukti Pembayaran</p>
                <img src="{{ asset('storage/'.$booking->payment_proof) }}" class="max-h-64 rounded border" alt="Bukti bayar">
            </div>
        @endif
    </div>
    @endif

    {{-- ===== Patungan ===== --}}
    @if($booking->split_count)
    <div class="bg-white rounded shadow p-6">
        <h2 class="font-bold text-lg">ðŸ¤ Patungan</h2>
        <p class="text-sm text-gray-600 mt-1">Dibagi <b>{{ $booking->split_count }} orang</b> âžœ <b>Rp {{ number_format($booking->shareAmount(),0,',','.') }}</b> per orang.
            Terkumpul <b>{{ $paidCount }}/{{ $booking->split_count }}</b> iuran lunas.</p>

        @if($booking->isJoinable())
            <div class="mt-3">
                <label class="block text-xs text-gray-500 mb-1">Link undangan (bagikan ke teman)</label>
                <div class="flex gap-2">
                    <input readonly value="{{ $joinUrl }}" onclick="this.select()" class="flex-1 border rounded px-3 py-2 text-sm bg-gray-50">
                    <a target="_blank" href="https://wa.me/?text={{ $waText }}" class="bg-green-600 text-white px-4 py-2 rounded text-sm">Bagikan WA</a>
                </div>
            </div>
        @endif

        <table class="w-full text-sm mt-4">
            <thead class="bg-gray-50 text-left"><tr><th class="p-2">Peserta</th><th class="p-2">Iuran</th><th class="p-2">Status</th><th class="p-2"></th></tr></thead>
            <tbody>
                <tr class="border-t"><td class="p-2">{{ auth()->user()->name }} (kamu / host)</td>
                    <td class="p-2">Rp {{ number_format($booking->shareAmount(),0,',','.') }}</td>
                    <td class="p-2 text-brand-700">Bayar ke Five Arena</td><td></td></tr>
                @foreach($booking->participants as $p)
                    <tr class="border-t">
                        <td class="p-2">{{ $p->user->name }}<div class="text-xs text-gray-500">{{ $p->user->phone }}</div></td>
                        <td class="p-2">Rp {{ number_format($p->share_amount,0,',','.') }}</td>
                        <td class="p-2">{!! $p->is_paid ? '<span class="text-brand-700">Lunas</span>' : '<span class="text-yellow-700">Belum bayar</span>' !!}</td>
                        <td class="p-2">
                            <form method="POST" action="{{ route('split.paid', $p) }}">@csrf
                                <button class="text-xs underline text-blue-600">{{ $p->is_paid ? 'Tandai belum' : 'Tandai lunas' }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @for($i = 0; $i < $booking->slotsLeft(); $i++)
                    <tr class="border-t text-gray-400"><td class="p-2" colspan="4">Slot kosongâ€¦</td></tr>
                @endfor
            </tbody>
        </table>
        <p class="text-xs text-gray-500 mt-3">Catatan: pembayaran ke Five Arena tetap dilakukan satu kali oleh kamu. Iuran teman dibayar ke kamu, lalu kamu tandai lunas di sini.</p>
    </div>
    @endif

    {{-- ===== Cari lawan ===== --}}
    @if($booking->is_open_match)
    <div class="bg-white rounded shadow p-6">
        <h2 class="font-bold text-lg">ðŸ¥… Cari Lawan</h2>
        <p class="text-sm text-gray-600 mt-1">Tim kamu: <b>{{ $booking->team_name }}</b>@if($booking->match_note) â€” {{ $booking->match_note }}@endif</p>

        @if($booking->opponent_id)
            <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded text-sm">
                ðŸŽ‰ <b>Tantangan diterima!</b> Lawan kamu: <b>{{ $booking->opponent_team }}</b> (kontak: {{ $booking->opponent->name }}, {{ $booking->opponent->phone }})
            </div>
        @elseif($booking->status !== 'confirmed')
            <p class="mt-3 text-sm text-yellow-700">Jadwal kamu akan tampil di daftar "Cari Lawan" setelah booking dikonfirmasi admin.</p>
        @else
            <p class="mt-3 text-sm text-blue-700">Jadwal kamu sedang tampil di daftar "Cari Lawan".</p>
            @forelse($booking->matchRequests->where('status','pending') as $req)
                <div class="mt-3 border rounded p-3 text-sm flex flex-wrap justify-between gap-2 items-center">
                    <div>
                        <b>{{ $req->team_name }}</b> <span class="text-gray-500">({{ $req->user->name }}, {{ $req->user->phone }})</span>
                        @if($req->message)<div class="text-gray-600">"{{ $req->message }}"</div>@endif
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('match.accept', $req) }}">@csrf <button class="bg-green-700 text-white px-3 py-1 rounded">Terima</button></form>
                        <form method="POST" action="{{ route('match.reject', $req) }}">@csrf <button class="bg-red-600 text-white px-3 py-1 rounded">Tolak</button></form>
                    </div>
                </div>
            @empty
                <p class="mt-3 text-sm text-gray-500">Belum ada tantangan masuk.</p>
            @endforelse
        @endif
    </div>
    @endif

    @if(in_array($booking->status, ['pending','verifying','confirmed']))
        <form method="POST" action="{{ route('booking.cancel', $booking) }}"
              onsubmit="return confirm('Yakin batalkan booking ini?')">
            @csrf
            <button class="text-red-600 text-sm underline">Batalkan booking (maks. H-1)</button>
        </form>
    @endif
</div>
@endsection
