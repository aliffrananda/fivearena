@extends('layouts.app')
@section('title', 'Kelola Lapangan')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Kelola Lapangan</h1>
    <a href="{{ route('admin.fields.create') }}" class="bg-brand-500 text-white px-4 py-2 rounded">+ Tambah</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Nama</th><th class="p-3">Lantai</th><th class="p-3">Harga Reguler</th>
        <th class="p-3">Harga Peak</th><th class="p-3">Status</th><th class="p-3"></th>
    </tr></thead>
    <tbody>
    @foreach($fields as $f)
        <tr class="border-t">
            <td class="p-3 font-semibold">{{ $f->name }}</td>
            <td class="p-3">{{ $f->floor_type }}</td>
            <td class="p-3">Rp {{ number_format($f->price_per_hour,0,',','.') }}</td>
            <td class="p-3">Rp {{ number_format($f->peak_price_per_hour,0,',','.') }}</td>
            <td class="p-3">{{ $f->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="p-3 flex gap-3">
                <a href="{{ route('admin.fields.edit', $f) }}" class="text-blue-600 underline">Edit</a>
                <form method="POST" action="{{ route('admin.fields.destroy', $f) }}" onsubmit="return confirm('Hapus lapangan ini? Semua booking terkait ikut terhapus.')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 underline">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
