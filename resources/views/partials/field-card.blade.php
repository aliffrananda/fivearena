<div class="field-card bg-white rounded-2xl shadow-sm hover:shadow-xl transition overflow-hidden flex flex-col" data-floor="{{ $f->floor_type }}">
    <div class="relative h-44">
        @if($f->image)
            <img src="{{ asset('images/fields/' . basename($f->image)) }}" class="h-full w-full object-cover" alt="{{ $f->name }}">
        @else
            <div class="h-full w-full flex items-center justify-center" style="background:linear-gradient(135deg,#2C99D6,#7CC3E8 55%,#A4CE8B)">
                @include('partials.ball', ['class' => 'w-20 h-20 drop-shadow-lg'])
            </div>
        @endif
        <span class="absolute top-3 left-3 bg-gray-900/85 text-white text-xs font-bold px-2.5 py-1 rounded-md">{{ $f->floor_type }}</span>
    </div>
    <div class="p-5 flex-1 flex flex-col">
        <h3 class="font-extrabold text-lg">{{ $f->name }}</h3>
        <p class="text-sm text-gray-500 mt-1 flex-1">{{ $f->description }}</p>
        <div class="mt-4 flex flex-wrap gap-2 text-xs font-semibold">
            <span class="bg-brand-100 text-brand-700 rounded-full px-3 py-1">Reguler Rp {{ number_format($f->price_per_hour,0,',','.') }}</span>
            <span class="bg-accent/60 text-brand-900 rounded-full px-3 py-1">≥17:00 Rp {{ number_format($f->peak_price_per_hour,0,',','.') }}</span>
        </div>
        <a href="{{ route('booking.create', $f) }}" class="mt-4 block text-center bg-brand-500 text-white rounded-xl py-2.5 font-semibold hover:bg-brand-600 transition">
            Cek Jadwal &amp; Booking <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
        </a>
    </div>
</div>
