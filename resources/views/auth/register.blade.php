@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Daftar Akun</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div><label class="block text-sm mb-1">Nama</label>
            <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block text-sm mb-1">No. WhatsApp</label>
            <input name="phone" value="{{ old('phone') }}" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block text-sm mb-1">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block text-sm mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" required></div>
        <button class="w-full bg-brand-500 text-white py-2 rounded hover:bg-brand-600">Daftar</button>
    </form>
</div>
@endsection
