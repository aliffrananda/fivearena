@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

{{-- ================= HERO BANNER ================= --}}
<section class="relative overflow-hidden rounded-3xl text-white mb-6 shadow-lg" style="background:linear-gradient(135deg,#1B7BB5 0%,#2C99D6 45%,#7CC3E8 78%,#A4CE8B 100%)">
    <svg class="absolute inset-0 w-full h-full opacity-10" viewBox="0 0 1200 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <circle cx="900" cy="200" r="170" fill="none" stroke="#fff" stroke-width="5"/>
        <line x1="900" y1="0" x2="900" y2="400" stroke="#fff" stroke-width="5"/>
    </svg>
    <div class="absolute -bottom-8 -left-8 w-64 h-28 bg-white/25 rounded-full blur-2xl"></div>
    <div class="relative z-10 px-6 md:px-10 py-8 md:py-10 max-w-2xl">
        <p class="text-xs font-bold tracking-[.3em] text-brand-100">PANEL ADMIN</p>
        <h1 class="font-display uppercase leading-[.9] text-6xl md:text-8xl mt-2">Kelola Arena</h1>
        <div class="w-12 h-0.5 bg-white/80 mt-5"></div>
        <p class="mt-4 text-lg font-semibold max-w-md">Pantau jadwal, verifikasi pembayaran, dan lihat pendapatan Five Arena dalam satu tempat.</p>
        <a href="{{ route('admin.bookings.index', ['status' => 'verifying']) }}" class="inline-flex items-center gap-2 mt-5 bg-white text-brand-700 font-bold rounded-lg px-5 py-2.5 shadow hover:bg-brand-100 transition">
            Verifikasi booking <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
        </a>
    </div>
    <div class="absolute z-10 right-4 md:right-12 bottom-3 md:top-1/2 md:-translate-y-1/2 w-28 md:w-56 rotate-12 pointer-events-none">
        @include('partials.ball', ['class' => 'w-full h-full drop-shadow-2xl'])
    </div>
</section>

{{-- ================= RINGKASAN ================= --}}
<section class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center text-xl"><i class="fa-solid fa-calendar-day"></i></div>
        <div>
            <div class="text-xs text-gray-500 font-semibold">Main Hari Ini</div>
            <div class="text-2xl font-extrabold">{{ $stats['today'] }} <span class="text-sm font-semibold text-gray-500">jadwal</span></div>
        </div>
    </div>
    <a href="{{ route('admin.bookings.index', ['status' => 'verifying']) }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-yellow-100 text-yellow-700 flex items-center justify-center text-xl"><i class="fa-solid fa-hourglass-half"></i></div>
        <div>
            <div class="text-xs text-gray-500 font-semibold">Perlu Verifikasi</div>
            <div class="text-2xl font-extrabold">{{ $stats['verifying'] }} <span class="text-sm font-semibold text-gray-500">booking</span></div>
        </div>
    </a>
    <a href="{{ route('admin.report') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-accent text-brand-900 flex items-center justify-center text-xl"><i class="fa-solid fa-money-bill-wave"></i></div>
        <div class="min-w-0">
            <div class="text-xs text-gray-500 font-semibold">Pendapatan Bulan Ini</div>
            <div class="text-xl font-extrabold text-brand-700 truncate">Rp {{ number_format($stats['revenue_month'],0,',','.') }}</div>
        </div>
    </a>
    <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center text-xl"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="text-xs text-gray-500 font-semibold">Total Customer</div>
            <div class="text-2xl font-extrabold">{{ $stats['customers'] }}</div>
        </div>
    </div>
</section>

{{-- ================= PANEL ================= --}}
<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-extrabold text-lg flex items-center gap-2 mb-3"><i class="fa-solid fa-calendar-check text-brand-700"></i> Jadwal Hari Ini</h2>
        @forelse($todayBookings as $b)
            <div class="flex justify-between gap-3 border-t border-brand-100 py-2.5 text-sm">
                <span>{{ $b->timeLabel() }} - {{ $b->field->name }}</span>
                <span class="text-gray-600 text-right">{{ $b->user->name }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Belum ada jadwal hari ini.</p>
        @endforelse
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-extrabold text-lg flex items-center gap-2 mb-3"><i class="fa-solid fa-futbol text-brand-700"></i> Lapangan Terlaris</h2>
        @foreach($topFields as $f)
            <div class="flex justify-between gap-3 border-t border-brand-100 py-2.5 text-sm">
                <span>{{ $f->name }}</span>
                <span class="bg-brand-100 text-brand-700 font-bold text-xs rounded-full px-3 py-1">{{ $f->confirmed_count }} booking</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
