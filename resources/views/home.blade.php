@extends('layouts.app')
@section('title', 'Booking Lapangan Futsal')

@section('bare')
@php $heroPlayer = file_exists(public_path('images/hero-player.png')); @endphp

{{-- ================= HERO ================= --}}
<section id="top" class="relative overflow-hidden text-white flex flex-col h-[100svh] min-h-[700px] max-h-[980px]"
         style="background:linear-gradient(180deg,#1B7FBF 0%,#2C99D6 45%,#5DB4E2 100%)">

    {{-- cahaya hijau pendukung (#A4CE8B) di dasar hero --}}
    <div class="absolute inset-x-0 bottom-0 h-44 pointer-events-none" style="background:linear-gradient(180deg,transparent,rgba(164,206,139,.55))"></div>

    {{-- awan --}}
    @include('partials.cloud', ['id' => 1, 'class' => 'absolute z-[1] w-[36vw] min-w-[240px] max-w-[600px]', 'style' => 'left:-7%;bottom:-10%'])
    @include('partials.cloud', ['id' => 2, 'class' => 'absolute z-[1] w-[32vw] min-w-[220px] max-w-[520px]', 'style' => 'right:-5%;bottom:3%'])
    @include('partials.cloud', ['id' => 3, 'class' => 'absolute z-[1] w-[16vw] min-w-[110px] max-w-[260px] opacity-80', 'style' => 'right:26%;top:50%'])
    @include('partials.cloud', ['id' => 4, 'class' => 'absolute z-[1] w-[12vw] min-w-[90px] max-w-[200px] opacity-70', 'style' => 'left:34%;top:60%'])

    {{-- header / navigasi --}}
    <header class="relative z-30 w-full max-w-[1500px] mx-auto px-6 md:px-10 py-5 flex items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <i class="fa-solid fa-futbol text-4xl"></i>
            <span class="font-extrabold leading-tight tracking-wider text-sm">FIVE<br>ARENA</span>
        </a>
        <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
            <a href="#top" class="border-b-2 border-white pb-1">Home</a>
            <a href="#lapangan" class="opacity-90 hover:opacity-100">Lapangan</a>
            <a href="#fitur" class="opacity-90 hover:opacity-100">Fitur</a>
            <a href="#membership" class="opacity-90 hover:opacity-100">Membership</a>
        </nav>
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="hidden sm:inline text-sm font-semibold hover:underline">Masuk</a>
            <a href="{{ route('register') }}" class="bg-white text-brand-700 font-bold text-sm rounded-lg px-4 py-2.5 shadow hover:bg-brand-100 transition">Book a court</a>
        </div>
    </header>

    {{-- isi hero --}}
    <div class="relative z-10 flex-1 min-h-0 w-full max-w-[1500px] mx-auto px-6 md:px-10 pb-10 md:pb-14 flex flex-col">
        <p id="heroTag" class="mt-3 md:mt-8 text-xs md:text-sm font-bold tracking-[.35em] transition-opacity duration-300">BOOK WITH PURPOSE</p>
        <h1 class="font-display uppercase whitespace-nowrap leading-[.85] mt-2 md:mt-4 -ml-1 md:-ml-3 select-none [font-size:min(20.5vw,21rem)]">Five Arena</h1>

        <div class="relative z-30 mt-auto max-w-md md:max-w-xl">
            <div class="w-16 h-1 rounded bg-accent mb-5"></div>
            <p id="heroLine" class="text-2xl md:text-4xl font-bold leading-snug transition-opacity duration-300">Booking lapangan futsal<br>tanpa ribet, tanpa bentrok.</p>
            <a href="#lapangan" class="inline-flex items-center gap-2 mt-6 md:mt-7 bg-white text-brand-700 font-bold rounded-lg px-6 py-3.5 shadow-lg hover:bg-brand-100 transition">
                Lihat lapangan <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
            </a>
            <div class="flex gap-3 mt-6">
                <button id="heroPrev" type="button" aria-label="Sebelumnya" class="w-11 h-11 rounded-lg bg-white text-brand-700 shadow flex items-center justify-center hover:bg-brand-100 transition"><i class="fa-solid fa-chevron-left"></i></button>
                <button id="heroNext" type="button" aria-label="Berikutnya" class="w-11 h-11 rounded-lg bg-white text-brand-700 shadow flex items-center justify-center hover:bg-brand-100 transition"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </div>

    {{-- pemain: menimpa huruf headline (di depan teks) --}}
    @if($heroPlayer)
        <img src="{{ asset('images/hero-player.png') }}" alt="Pemain futsal Five Arena"
             class="absolute z-20 bottom-0 right-[2%] md:right-[9%] h-[58%] md:h-[82%] w-auto max-w-none object-contain object-bottom pointer-events-none drop-shadow-[0_25px_35px_rgba(15,63,92,0.45)]">
    @else
        <div class="absolute z-20 right-[7%] top-[34%] w-[26vw] min-w-[150px] max-w-[380px] rotate-12 pointer-events-none">
            @include('partials.ball', ['class' => 'w-full h-full drop-shadow-2xl'])
        </div>
    @endif
</section>

<script>
    // Slider teks hero (tombol panah + otomatis tiap 6 detik)
    (() => {
        const slides = [
            { tag: 'BOOK WITH PURPOSE', line: 'Booking lapangan futsal<br>tanpa ribet, tanpa bentrok.' },
            { tag: 'PLAY TOGETHER', line: 'Cari lawan sparring & patungan<br>bareng teman satu tim.' },
            { tag: 'EARN MORE', line: 'Kumpulkan poin tiap main<br>dan naik tier member.' },
        ];
        let i = 0;
        const tag = document.getElementById('heroTag'), line = document.getElementById('heroLine');
        const show = n => {
            i = (n + slides.length) % slides.length;
            tag.style.opacity = 0; line.style.opacity = 0;
            setTimeout(() => {
                tag.textContent = slides[i].tag; line.innerHTML = slides[i].line;
                tag.style.opacity = 1; line.style.opacity = 1;
            }, 250);
        };
        document.getElementById('heroPrev').addEventListener('click', () => show(i - 1));
        document.getElementById('heroNext').addEventListener('click', () => show(i + 1));
        setInterval(() => show(i + 1), 6000);
    })();
</script>

{{-- ================= LAPANGAN ================= --}}
<section id="lapangan" class="bg-brand-50 py-16">
    <div class="max-w-6xl mx-auto px-6">
        <p class="text-xs font-bold tracking-[.3em] text-brand-700">LAPANGAN KAMI</p>
        <h2 class="font-display text-4xl md:text-5xl uppercase mt-1">Pilih Arena Kamu</h2>
        <p class="text-gray-600 mt-2">Buka setiap hari 08:00 - 24:00. Harga otomatis menyesuaikan jam sibuk.</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            @forelse($fields as $f)
                @include('partials.field-card', ['f' => $f])
            @empty
                <p class="text-gray-500">Belum ada lapangan tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= FITUR ================= --}}
<section id="fitur" class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6">
        <p class="text-xs font-bold tracking-[.3em] text-brand-700">KENAPA FIVE ARENA</p>
        <h2 class="font-display text-4xl md:text-5xl uppercase mt-1">Lebih dari Sekadar Booking</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
            @foreach([
                ['fa-calendar-check', 'Jadwal Real-time', 'Slot terisi langsung terkunci, anti double booking.'],
                ['fa-shirt', 'Sewa Tambahan', 'Sewa bola, rompi, dan sepatu sekalian saat booking.'],
                ['fa-people-arrows', 'Cari Lawan', 'Butuh sparring? Pasang jadwalmu dan terima tantangan.'],
                ['fa-people-group', 'Patungan', 'Bagi biaya ke teman lewat satu link undangan.'],
            ] as [$icon, $title, $desc])
                <div class="rounded-2xl p-6 bg-brand-50 border border-brand-100">
                    <div class="w-12 h-12 rounded-xl bg-accent text-brand-900 flex items-center justify-center text-xl"><i class="fa-solid {{ $icon }}"></i></div>
                    <h3 class="font-extrabold mt-4">{{ $title }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= MEMBERSHIP ================= --}}
<section id="membership" class="py-16" style="background:linear-gradient(180deg,#F8FAFC,#E8F4FB)">
    <div class="max-w-6xl mx-auto px-6">
        <p class="text-xs font-bold tracking-[.3em] text-brand-700">MEMBERSHIP</p>
        <h2 class="font-display text-4xl md:text-5xl uppercase mt-1">Main Makin Sering, Makin Untung</h2>
        <p class="text-gray-600 mt-2">Dapat 1 poin tiap Rp {{ number_format(\App\Services\LoyaltyService::EARN_PER_RUPIAH,0,',','.') }}. Tukar poin jadi potongan harga (1 poin = Rp {{ \App\Services\LoyaltyService::POINT_VALUE }}).</p>
        <div class="grid md:grid-cols-3 gap-5 mt-8">
            @foreach(\App\Services\LoyaltyService::TIERS as $name => $min)
                <div class="rounded-2xl bg-white p-6 shadow-sm {{ $name === 'Gold' ? 'ring-2 ring-accent' : '' }}">
                    <div class="text-sm font-bold text-brand-700">{{ $name }}</div>
                    <div class="font-display text-4xl mt-1">{{ $min === 0 ? 'Gratis' : number_format($min,0,',','.').' poin' }}</div>
                    <p class="text-sm text-gray-600 mt-2">Bonus poin <b>{{ \App\Services\LoyaltyService::MULTIPLIER[$name] }}×</b> setiap booking.</p>
                </div>
            @endforeach
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('register') }}" class="inline-block bg-brand-500 text-white font-bold rounded-lg px-8 py-3 hover:bg-brand-600 transition">Daftar Sekarang</a>
        </div>
    </div>
</section>

<footer class="bg-brand-800 text-brand-100 text-center text-sm py-6">&copy; {{ date('Y') }} Five Arena - Sistem Booking Futsal</footer>
@endsection
