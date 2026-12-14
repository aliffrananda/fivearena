@extends('layouts.app')
@section('title', $addon->exists ? 'Edit Add-on' : 'Tambah Add-on')
@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $addon->exists ? 'Edit' : 'Tambah' }} Add-on</h1>
    <form method="POST" class="space-y-4"
          action="{{ $addon->exists ? route('admin.addons.update', $addon) : route('admin.addons.store') }}">
        @csrf
        @if($addon->exists) @method('PUT') @endif
        <div><label class="block text-sm mb-1">Nama</label>
            <input name="name" value="{{ old('name', $addon->name) }}" class="w-full border rounded px-3 py-2" required></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $addon->price) }}" class="w-full border rounded px-3 py-2" required></div>
            <div><label class="block text-sm mb-1">Maks qty / booking</label>
                <input type="number" name="max_qty" value="{{ old('max_qty', $addon->max_qty) }}" class="w-full border rounded px-3 py-2" required></div>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $addon->is_active))> Aktif (tampil di form booking)
        </label>
        <div class="flex gap-3">
            <button class="bg-brand-500 text-white px-5 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.addons.index') }}" class="px-5 py-2 border rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
