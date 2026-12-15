@extends('layouts.app')
@section('title', 'Booking '.$field->name)
@section('content')
<div class="bg-white rounded shadow p-6">
    @if($field->image)
        <img src="{{ asset('images/fields/' . basename($field->image)) }}" alt="{{ $field->name }}" class="w-full h-48 md:h-64 object-cover rounded-xl mb-5">
    @endif
    <h1 class="text-2xl font-bold">{{ $field->name }} <span class="text-base font-normal text-gray-500">- Lantai {{ $field->floor_type }}</span></h1>

    <form method="GET" class="mt-4">
        <label class="block text-sm mb-1">Pilih Tanggal</label>
        <input type="date" name="date" value="{{ $date }}" min="{{ now()->toDateString() }}"
               onchange="this.form.submit()" class="border rounded px-3 py-2">
    </form>

    <form method="POST" action="{{ route('booking.store', $field) }}" class="mt-6">
        @csrf
        <input type="hidden" name="booking_date" value="{{ $date }}">

        {{-- ===== Jam & durasi ===== --}}
        <p class="text-sm font-semibold mb-2">Pilih Jam Mulai
            <span class="font-normal text-gray-500">(abu-abu = sudah terisi / lewat)</span></p>
        <div class="grid grid-cols-4 md:grid-cols-8 gap-2">
            @for($h = \App\Models\Field::OPEN_HOUR; $h < \App\Models\Field::CLOSE_HOUR; $h++)
                @php $disabled = in_array($h, $booked) || ($isToday && $h <= $nowHour); @endphp
                <label class="block">
                    <input type="radio" name="start_hour" value="{{ $h }}" class="peer hidden"
                           @disabled($disabled) @checked(old('start_hour') == $h)>
                    <span class="block text-center py-2 rounded border text-sm
                        {{ $disabled ? 'bg-gray-200 text-gray-400 line-through cursor-not-allowed' : 'cursor-pointer hover:bg-brand-50 peer-checked:bg-brand-500 peer-checked:text-white' }}">
                        {{ sprintf('%02d:00', $h) }}
                    </span>
                </label>
            @endfor
        </div>

        <div class="mt-4 max-w-xs">
            <label class="block text-sm mb-1">Durasi</label>
            <select name="duration" id="duration" class="border rounded px-3 py-2 w-full">
                @foreach([1,2,3,4] as $d)
                    <option value="{{ $d }}" @selected(old('duration') == $d)>{{ $d }} jam</option>
                @endforeach
            </select>
        </div>

        {{-- ===== Sewa tambahan ===== --}}
        @if($addons->count())
        <div class="mt-6 border-t pt-4">
            <h2 class="font-bold mb-2">🎽 Sewa Tambahan <span class="text-sm font-normal text-gray-500">(opsional)</span></h2>
            <div class="grid md:grid-cols-3 gap-3">
                @foreach($addons as $a)
                    <div class="border rounded p-3 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-sm font-semibold">{{ $a->name }}</div>
                            <div class="text-xs text-gray-500">Rp {{ number_format($a->price,0,',','.') }} (maks {{ $a->max_qty }})</div>
                        </div>
                        <input type="number" name="addons[{{ $a->id }}]" min="0" max="{{ $a->max_qty }}"
                               value="{{ old('addons.'.$a->id, 0) }}" data-price="{{ $a->price }}"
                               class="addon-qty w-16 border rounded px-2 py-1 text-center">
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ===== Poin loyalitas ===== --}}
        <div class="mt-6 border-t pt-4">
            <h2 class="font-bold mb-2">⭐ Tukar Poin</h2>
            <p class="text-sm text-gray-600">Saldo kamu: <b>{{ number_format($userPoints) }} poin</b>. 1 poin = Rp 100, maksimal diskon 50% dari total.</p>
            <div class="mt-2 flex items-center gap-3">
                <input type="number" name="use_points" id="use_points" min="0" value="{{ old('use_points', 0) }}"
                       class="w-28 border rounded px-3 py-2" @disabled($userPoints < 1)>
                <span class="text-sm text-gray-500">poin (maks dipakai: <b id="max_points">0</b>)</span>
            </div>
        </div>

        {{-- ===== Patungan ===== --}}
        <div class="mt-6 border-t pt-4">
            <h2 class="font-bold mb-2">🤝 Patungan <span class="text-sm font-normal text-gray-500">(opsional)</span></h2>
            <div class="flex flex-wrap items-center gap-3">
                <select name="split_count" id="split_count" class="border rounded px-3 py-2">
                    <option value="">Bayar sendiri</option>
                    @foreach(range(2,10) as $n)
                        <option value="{{ $n }}" @selected(old('split_count') == $n)>Patungan {{ $n }} orang</option>
                    @endforeach
                </select>
                <span class="text-sm text-gray-600" id="split_info"></span>
            </div>
            <p class="text-xs text-gray-500 mt-1">Setelah booking dibuat, kamu dapat link undangan untuk dibagikan ke teman.</p>
        </div>

        {{-- ===== Cari lawan ===== --}}
        <div class="mt-6 border-t pt-4">
            <h2 class="font-bold mb-2">🥅 Cari Lawan <span class="text-sm font-normal text-gray-500">(opsional)</span></h2>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_open_match" value="1" id="open_match" @checked(old('is_open_match'))>
                Tampilkan jadwal ini di daftar "Cari Lawan" (aktif setelah booking dikonfirmasi)
            </label>
            <div id="match_fields" class="mt-3 grid md:grid-cols-2 gap-3 {{ old('is_open_match') ? '' : 'hidden' }}">
                <input name="team_name" value="{{ old('team_name') }}" placeholder="Nama tim kamu" class="border rounded px-3 py-2">
                <input name="match_note" value="{{ old('match_note') }}" placeholder="Catatan (level, santai/serius, dll)" class="border rounded px-3 py-2">
            </div>
        </div>

        {{-- ===== Ringkasan ===== --}}
        <div class="mt-6 bg-brand-50 border border-brand-200 rounded p-4 text-sm space-y-1">
            <div class="flex justify-between"><span>Sewa lapangan</span><span id="s_field">Rp 0</span></div>
            <div class="flex justify-between"><span>Sewa tambahan</span><span id="s_addons">Rp 0</span></div>
            <div class="flex justify-between text-green-700"><span>Diskon poin</span><span id="s_discount">- Rp 0</span></div>
            <div class="flex justify-between text-lg font-bold border-t pt-1"><span>Total</span><span id="s_total" class="text-brand-700">Rp 0</span></div>
        </div>

        <button class="mt-6 bg-brand-500 text-white px-6 py-2 rounded hover:bg-brand-600">Booking Sekarang</button>
    </form>
</div>

<script>
    const normal = {{ $field->price_per_hour }}, peak = {{ $field->peak_price_per_hour }}, peakStart = {{ \App\Models\Field::PEAK_START }};
    const userPoints = {{ $userPoints }}, pointValue = {{ \App\Services\LoyaltyService::POINT_VALUE }}, maxPct = {{ \App\Services\LoyaltyService::MAX_DISCOUNT_PERCENT }};
    const fmt = n => 'Rp ' + n.toLocaleString('id-ID');
    const $ = id => document.getElementById(id);

    function calc() {
        const r = document.querySelector('input[name=start_hour]:checked');
        const d = parseInt($('duration').value);
        let fieldTotal = 0;
        if (r) { for (let h = parseInt(r.value); h < parseInt(r.value) + d; h++) fieldTotal += h >= peakStart ? peak : normal; }

        let addonsTotal = 0;
        document.querySelectorAll('.addon-qty').forEach(i => addonsTotal += (parseInt(i.value) || 0) * parseInt(i.dataset.price));

        const subtotal = fieldTotal + addonsTotal;
        const maxPts = Math.max(0, Math.min(userPoints, Math.floor(Math.floor(subtotal * maxPct / 100) / pointValue)));
        $('max_points').textContent = maxPts;
        const up = $('use_points');
        up.max = maxPts;
        let pts = Math.min(parseInt(up.value) || 0, maxPts);
        if ((parseInt(up.value) || 0) > maxPts) up.value = maxPts;
        const discount = pts * pointValue;
        const total = subtotal - discount;

        $('s_field').textContent = fmt(fieldTotal);
        $('s_addons').textContent = fmt(addonsTotal);
        $('s_discount').textContent = '- ' + fmt(discount);
        $('s_total').textContent = fmt(total);

        const n = parseInt($('split_count').value);
        $('split_info').textContent = n ? ('≈ ' + fmt(Math.ceil(total / n)) + ' per orang') : '';
    }

    document.querySelectorAll('input[name=start_hour], .addon-qty, #use_points, #duration, #split_count')
        .forEach(i => { i.addEventListener('change', calc); i.addEventListener('input', calc); });
    $('open_match').addEventListener('change', e => $('match_fields').classList.toggle('hidden', !e.target.checked));
    calc();
</script>
@endsection
