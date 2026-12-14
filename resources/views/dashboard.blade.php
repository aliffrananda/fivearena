@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- ================= HERO BANNER ================= --}}
<section class="relative overflow-hidden rounded-3xl text-white mb-6 shadow-lg" style="background:linear-gradient(135deg,#1B7BB5 0%,#2C99D6 45%,#7CC3E8 78%,#A4CE8B 100%)">
    <svg class="absolute inset-0 w-full h-full opacity-10" viewBox="0 0 1200 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <circle cx="900" cy="200" r="170" fill="none" stroke="#fff" stroke-width="5"/>
        <line x1="900" y1="0" x2="900" y2="400" stroke="#fff" stroke-width="5"/>
    </svg>
    <div class="absolute -bottom-8 -left-8 w-64 h-28 bg-white/25 rounded-full blur-2xl"></div>
    <div class="relative z-10 px-6 md:px-10 py-8 md:py-10 max-w-2xl">
        <p class="text-xs font-bold tracking-[.3em] text-brand-100">HALO, {{ strtoupper(explode(' ', $user->name)[0]) }}</p>
        <h1 class="font-display uppercase leading-[.9] text-6xl md:text-8xl mt-2">Main Seru</h1>
        <div class="w-12 h-0.5 bg-white/80 mt-5"></div>
        <p class="mt-4 text-lg font-semibold max-w-sm">Pilih lapangan, cek jadwal, dan booking dalam hitungan menit.</p>
        <a href="#katalog" class="inline-flex items-center gap-2 mt-5 bg-white text-brand-700 font-bold rounded-lg px-5 py-2.5 shadow hover:bg-brand-100 transition">
            Lihat lapangan <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
        </a>
    </div>
    <div class="absolute z-10 right-4 md:right-12 bottom-3 md:top-1/2 md:-translate-y-1/2 w-28 md:w-56 rotate-12 pointer-events-none">
        @include('partials.ball', ['class' => 'w-full h-full drop-shadow-2xl'])
    </div>
</section>

{{-- ================= RINGKASAN ================= --}}
<section class="grid md:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('member') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-accent text-brand-900 flex items-center justify-center text-xl"><i class="fa-solid fa-star"></i></div>
        <div>
            <div class="text-xs text-gray-500 font-semibold">Saldo Poin · {{ $user->tier() }}</div>
            <div class="text-2xl font-extrabold text-brand-700">{{ number_format($user->points) }}</div>
        </div>
    </a>
    <a href="{{ route('booking.index') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-yellow-100 text-yellow-700 flex items-center justify-center text-xl"><i class="fa-solid fa-hourglass-half"></i></div>
        <div>
            <div class="text-xs text-gray-500 font-semibold">Menunggu Pembayaran</div>
            <div class="text-2xl font-extrabold">{{ $pendingCount }} <span class="text-sm font-semibold text-gray-500">booking</span></div>
        </div>
    </a>
    <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center text-xl"><i class="fa-solid fa-calendar-day"></i></div>
        <div class="min-w-0">
            <div class="text-xs text-gray-500 font-semibold">Jadwal Main Berikutnya</div>
            @if($nextBooking)
                <div class="font-extrabold truncate">{{ $nextBooking->field->name }}</div>
                <div class="text-xs text-gray-600">{{ $nextBooking->booking_date->format('d M Y') }} · {{ $nextBooking->timeLabel() }}</div>
            @else
                <div class="font-bold text-gray-400">Belum ada jadwal</div>
            @endif
        </div>
    </div>
</section>

{{-- ================= FILTER JENIS LANTAI ================= --}}
<h2 class="font-extrabold text-lg flex items-center gap-2"><i class="fa-solid fa-tags text-brand-700"></i> Jenis Lantai</h2>
<div id="chips" class="flex flex-wrap gap-2 mt-3 mb-8">
    <button type="button" data-filter="all" class="chip px-5 py-2 rounded-full text-sm font-bold bg-gray-900 text-white">Semua</button>
    @foreach($floorTypes as $t)
        <button type="button" data-filter="{{ $t }}" class="chip px-5 py-2 rounded-full text-sm font-bold bg-white text-gray-700 border border-brand-200 hover:bg-brand-100">{{ $t }}</button>
    @endforeach
</div>

{{-- ================= KATALOG ================= --}}
<h2 id="katalog" class="font-extrabold text-lg flex items-center gap-2 scroll-mt-20"><i class="fa-solid fa-futbol text-brand-700"></i> Katalog Lapangan</h2>
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6 mt-4">
    @forelse($fields as $f)
        @include('partials.field-card', ['f' => $f])
    @empty
        <p class="text-gray-500">Belum ada lapangan tersedia.</p>
    @endforelse
</div>

<script>
    const chips = document.querySelectorAll('.chip');
    chips.forEach(c => c.addEventListener('click', () => {
        const f = c.dataset.filter;
        chips.forEach(x => {
            const on = x === c;
            x.classList.toggle('bg-gray-900', on); x.classList.toggle('text-white', on);
            x.classList.toggle('bg-white', !on); x.classList.toggle('text-gray-700', !on);
        });
        document.querySelectorAll('.field-card').forEach(card => {
            card.classList.toggle('hidden', f !== 'all' && card.dataset.floor !== f);
        });
    }));
</script>
@endsection
