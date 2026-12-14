@php
    $authUser = auth()->user();
    $isAdmin = $authUser && $authUser->isAdmin();
    $isCustomer = $authUser && !$isAdmin;
    $useSidebar = (bool) $authUser;
    $me = $authUser;
    $menu = [];
    if ($isCustomer) {
        $pendingCount = \App\Models\Booking::where('user_id', $me->id)->where('status', 'pending')->count();
        $menu = [
            ['route' => 'home', 'active' => ['home', 'booking.create'], 'icon' => 'fa-house', 'label' => 'Dashboard / Katalog'],
            ['route' => 'booking.index', 'active' => ['booking.index', 'booking.show', 'split.*'], 'icon' => 'fa-clock-rotate-left', 'label' => 'Riwayat Booking', 'badge' => $pendingCount],
            ['route' => 'match.index', 'active' => ['match.*'], 'icon' => 'fa-people-arrows', 'label' => 'Cari Lawan'],
            ['route' => 'member', 'active' => ['member'], 'icon' => 'fa-star', 'label' => 'Member & Poin'],
        ];
    } elseif ($isAdmin) {
        $verifyCount = \App\Models\Booking::where('status', 'verifying')->count();
        $menu = [
            ['route' => 'admin.dashboard', 'active' => ['admin.dashboard'], 'icon' => 'fa-gauge-high', 'label' => 'Dashboard'],
            ['route' => 'admin.bookings.index', 'active' => ['admin.bookings.*'], 'icon' => 'fa-calendar-check', 'label' => 'Kelola Booking', 'badge' => $verifyCount],
            ['route' => 'admin.fields.index', 'active' => ['admin.fields.*'], 'icon' => 'fa-futbol', 'label' => 'Kelola Lapangan'],
            ['route' => 'admin.addons.index', 'active' => ['admin.addons.*'], 'icon' => 'fa-shirt', 'label' => 'Kelola Add-on'],
            ['route' => 'admin.report', 'active' => ['admin.report'], 'icon' => 'fa-chart-line', 'label' => 'Laporan'],
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Five Arena') - Five Arena</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Palet Five Arena: brand = biru utama (#2C99D6), brand-50 = #F8FAFC (latar), accent = hijau pendukung (#A4CE8B)
        tailwind.config = {
            theme: { extend: {
                colors: {
                    brand: {
                        50: '#F8FAFC', 100: '#E8F4FB', 200: '#CBE7F6', 300: '#98CFEC', 400: '#5DB4E2',
                        500: '#2C99D6', 600: '#2386BE', 700: '#1C6F9F', 800: '#165A82', 900: '#0F3F5C'
                    },
                    accent: { DEFAULT: '#A4CE8B', light: '#C3DFAF', dark: '#7FB466' }
                },
                fontFamily: {
                    sans: ['Montserrat', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    display: ['Anton', 'Impact', 'sans-serif']
                }
            } }
        }
    </script>
</head>
<body class="bg-brand-50 text-gray-800 font-sans">

@if($useSidebar)
{{-- =================== SHELL SIDEBAR (CUSTOMER & ADMIN) =================== --}}
<div class="min-h-screen flex">
    <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    <aside id="sidebar" class="fixed lg:sticky top-0 z-40 h-screen w-64 shrink-0 bg-white border-r border-brand-100 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('home') }}" class="px-5 py-5 flex items-center gap-2 border-b border-brand-100">
            <i class="fa-solid fa-futbol text-2xl text-brand-700"></i>
            <span class="font-extrabold text-xl text-brand-700">FiveArena</span>
        </a>

        <nav class="p-3 flex-1 overflow-y-auto text-sm font-semibold space-y-1">
            @foreach($menu as $m)
                @php $on = request()->routeIs(...$m['active']); @endphp
                <a href="{{ route($m['route']) }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ $on ? 'bg-brand-500 text-white shadow' : 'text-gray-700 hover:bg-brand-100' }}">
                    <i class="fa-solid {{ $m['icon'] }} w-5 text-center"></i>
                    <span class="flex-1">{{ $m['label'] }}</span>
                    @if(!empty($m['badge']))
                        <span class="bg-red-600 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ $m['badge'] }}</span>
                    @endif
                </a>
            @endforeach

            <div class="pt-3">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-brand-500 text-white shadow' : 'text-gray-700 hover:bg-brand-100' }}">
                    <i class="fa-solid fa-user-gear w-5 text-center"></i> <span>Pengaturan Profil</span>
                </a>
            </div>

            <p class="px-4 pt-5 pb-1 text-xs font-extrabold tracking-wider text-gray-500">AKUN</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-red-600 hover:bg-red-50 transition">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> <span>Keluar</span>
                </button>
            </form>
        </nav>

        <div class="p-4 border-t border-brand-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-accent text-brand-900 font-extrabold flex items-center justify-center">{{ strtoupper(mb_substr($me->name, 0, 1)) }}</div>
            <div class="min-w-0">
                <div class="text-sm font-bold truncate">{{ $me->name }}</div>
                <div class="text-xs text-gray-500">{{ $isAdmin ? 'Administrator' : 'Tier '.$me->tier() }}</div>
            </div>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-brand-100 px-4 py-3 flex items-center justify-between">
            <button id="menuBtn" type="button" class="lg:hidden border border-brand-700 text-brand-700 rounded-lg px-3 py-1.5" aria-label="Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <span class="hidden lg:block text-sm text-gray-500">Halo, <b class="text-gray-800">{{ explode(' ', $me->name)[0] }}</b> 👋</span>
            @if($isAdmin)
                <a href="{{ route('admin.bookings.index', ['status' => 'verifying']) }}" class="flex items-center gap-2 bg-yellow-100 text-yellow-800 font-bold text-sm rounded-full px-4 py-1.5 hover:bg-yellow-200">
                    <i class="fa-solid fa-hourglass-half"></i> {{ $verifyCount }} perlu verifikasi
                </a>
            @else
                <a href="{{ route('member') }}" class="flex items-center gap-2 bg-brand-100 text-brand-700 font-bold text-sm rounded-full px-4 py-1.5 hover:bg-brand-200">
                    <i class="fa-solid fa-star text-yellow-500"></i> {{ number_format($me->points) }} poin
                </a>
            @endif
        </header>

        <main class="flex-1 w-full {{ $isAdmin ? 'max-w-7xl' : 'max-w-6xl' }} mx-auto p-4 md:p-6">
            @include('partials.flash')
            @yield('content')
        </main>
        <footer class="text-center text-xs text-gray-500 py-4">&copy; {{ date('Y') }} Five Arena - Sistem Booking Futsal</footer>
    </div>
</div>
<script>
    const sb = document.getElementById('sidebar'), ov = document.getElementById('overlay');
    const toggle = open => { sb.classList.toggle('-translate-x-full', !open); ov.classList.toggle('hidden', !open); };
    document.getElementById('menuBtn').addEventListener('click', () => toggle(sb.classList.contains('-translate-x-full')));
    ov.addEventListener('click', () => toggle(false));
</script>

@elseif($__env->hasSection('bare'))
{{-- =================== LANDING PAGE (tanpa shell) =================== --}}
@yield('bare')

@else
{{-- =================== SHELL TAMU: TOP NAV =================== --}}
<div class="min-h-screen flex flex-col">
    <nav class="bg-brand-600 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="text-xl font-extrabold"><i class="fa-solid fa-futbol mr-1 text-accent"></i> Five Arena</a>
            <div class="flex flex-wrap items-center gap-4 text-sm font-semibold">
                    <a href="{{ route('login') }}" class="hover:text-accent">Login</a>
                    <a href="{{ route('register') }}" class="bg-accent text-brand-900 px-4 py-1.5 rounded-lg font-bold hover:bg-accent-light">Daftar</a>
            </div>
        </div>
    </nav>
    <main class="max-w-6xl w-full mx-auto px-4 py-6 flex-1">
        @include('partials.flash')
        @yield('content')
    </main>
    <footer class="text-center text-sm text-gray-500 py-4">&copy; {{ date('Y') }} Five Arena - Sistem Booking Futsal</footer>
</div>
@endif
</body>
</html>
