@extends('layouts.app')
@section('title', $field->exists ? 'Edit Lapangan' : 'Tambah Lapangan')
@section('content')
<div class="max-w-xl mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $field->exists ? 'Edit' : 'Tambah' }} Lapangan</h1>
    <form method="POST" enctype="multipart/form-data" class="space-y-4"
          action="{{ $field->exists ? route('admin.fields.update', $field) : route('admin.fields.store') }}">
        @csrf
        @if($field->exists) @method('PUT') @endif

        <div><label class="block text-sm mb-1">Nama</label>
            <input name="name" value="{{ old('name', $field->name) }}" class="w-full border rounded px-3 py-2" required></div>
        <div><label class="block text-sm mb-1">Jenis Lantai</label>
            <select name="floor_type" class="w-full border rounded px-3 py-2">
                @foreach(['Vinyl','Sintetis','Parket'] as $t)
                    <option @selected(old('floor_type', $field->floor_type) === $t)>{{ $t }}</option>
                @endforeach
            </select></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm mb-1">Harga Reguler /jam</label>
                <input type="number" name="price_per_hour" value="{{ old('price_per_hour', $field->price_per_hour) }}" class="w-full border rounded px-3 py-2" required></div>
            <div><label class="block text-sm mb-1">Harga Peak /jam (≥17:00)</label>
                <input type="number" name="peak_price_per_hour" value="{{ old('peak_price_per_hour', $field->peak_price_per_hour) }}" class="w-full border rounded px-3 py-2" required></div>
        </div>
        <div><label class="block text-sm mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description', $field->description) }}</textarea></div>
        <div><label class="block text-sm mb-1">Foto (opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2"></div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $field->is_active))> Aktif (tampil di customer)
        </label>
        <div class="flex gap-3">
            <button class="bg-brand-500 text-white px-5 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.fields.index') }}" class="px-5 py-2 border rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
