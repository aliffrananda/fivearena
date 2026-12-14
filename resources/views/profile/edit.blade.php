@extends('layouts.app')
@section('title', 'Pengaturan Profil')
@section('content')
<h1 class="text-2xl font-extrabold mb-4 flex items-center gap-2"><i class="fa-solid fa-user-gear text-brand-700"></i> Pengaturan Profil</h1>

<form method="POST" action="{{ route('profile.update') }}" class="max-w-2xl space-y-6">
    @csrf @method('PUT')

    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-bold mb-4">Data Diri</h2>
        <div class="space-y-4">
            <div><label class="block text-sm mb-1">Nama</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-lg px-3 py-2" required></div>
            <div><label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-lg px-3 py-2" required></div>
            <div><label class="block text-sm mb-1">No. WhatsApp</label>
                <input name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border rounded-lg px-3 py-2" required></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-bold mb-1">Ganti Password</h2>
        <p class="text-xs text-gray-500 mb-4">Kosongkan kalau tidak ingin mengganti password.</p>
        <div class="space-y-4">
            <div><label class="block text-sm mb-1">Password Lama</label>
                <input type="password" name="current_password" class="w-full border rounded-lg px-3 py-2"></div>
            <div class="grid md:grid-cols-2 gap-4">
                <div><label class="block text-sm mb-1">Password Baru</label>
                    <input type="password" name="password" class="w-full border rounded-lg px-3 py-2"></div>
                <div><label class="block text-sm mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded-lg px-3 py-2"></div>
            </div>
        </div>
    </div>

    <button class="bg-brand-500 text-white font-bold px-6 py-2.5 rounded-xl hover:bg-brand-600 transition">Simpan Perubahan</button>
</form>
@endsection
