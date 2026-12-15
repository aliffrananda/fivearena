@extends('layouts.app')
@section('title', 'Booking ' . $field->name)
@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-6">
    @if($field->image)
        <img src="{{ asset('images/fields/' . basename($field->image)) }}" alt="{{ $field->name }}" class="w-full h-48 md:h-64 object-cover rounded-xl mb-5">
    @endif
    <h1 class="text-2xl font-bold mb-2">{{ $field->name }}</h1>
    <p class="text-gray-600 mb-4">{{ $field->description }}</p>

    <form method="POST" action="{{ route('booking.store', $field) }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Main</label>
            <input type="date" name="booking_date" value="{{ old('booking_date', now()->toDateString()) }}" class="border rounded-lg px-3 py-2 w-full" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Jam Mulai</label>
            <input type="number" name="start_hour" min="6" max="22" value="{{ old('start_hour', 16) }}" class="border rounded-lg px-3 py-2 w-full" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Durasi (Jam)</label>
            <input type="number" name="duration" min="1" max="5" value="{{ old('duration', 1) }}" class="border rounded-lg px-3 py-2 w-full" required>
        </div>
        <button class="bg-brand-500 text-white px-5 py-2.5 rounded-lg font-medium">Lanjutkan Booking</button>
    </form>
</div>
@endsection
