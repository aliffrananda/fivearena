<div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
    <div class="relative h-44 bg-gray-100">
        @if($f->image)
            <img src="{{ asset('images/fields/' . basename($f->image)) }}" class="h-full w-full object-cover" alt="{{ $f->name }}">
        @endif
        <span class="absolute top-3 left-3 bg-gray-900/80 text-white text-xs px-2.5 py-1 rounded-full capitalize">{{ $f->type }}</span>
    </div>
    <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
            <h3 class="font-bold text-lg text-gray-900">{{ $f->name }}</h3>
            <p class="text-sm text-gray-500 line-clamp-2 mt-1">{{ $f->description }}</p>
        </div>
        <div class="mt-4">
            <div class="flex items-center justify-between text-xs text-gray-600 mb-3">
                <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded">Reguler Rp {{ number_format($f->price_regular,0,',','.') }}</span>
                <span class="bg-green-50 text-green-700 px-2 py-1 rounded">≥17:00 Rp {{ number_format($f->price_peak,0,',','.') }}</span>
            </div>
            <a href="{{ route('booking.create', $f) }}" class="block text-center bg-brand-500 hover:bg-brand-600 text-white font-medium py-2 rounded-lg text-sm">
                Cek Jadwal & Booking →
            </a>
        </div>
    </div>
</div>
