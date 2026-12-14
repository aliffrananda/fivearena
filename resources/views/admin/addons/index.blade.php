@extends('layouts.app')
@section('title', 'Kelola Add-on')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Kelola Sewa Tambahan</h1>
    <a href="{{ route('admin.addons.create') }}" class="bg-brand-500 text-white px-4 py-2 rounded">+ Tambah</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Nama</th><th class="p-3">Harga</th><th class="p-3">Maks / booking</th><th class="p-3">Status</th><th class="p-3"></th>
    </tr></thead>
    <tbody>
    @forelse($addons as $a)
        <tr class="border-t">
            <td class="p-3 font-semibold">{{ $a->name }}</td>
            <td class="p-3">Rp {{ number_format($a->price,0,',','.') }}</td>
            <td class="p-3">{{ $a->max_qty }}</td>
            <td class="p-3">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="p-3 flex gap-3">
                <a href="{{ route('admin.addons.edit', $a) }}" class="text-blue-600 underline">Edit</a>
                <form method="POST" action="{{ route('admin.addons.destroy', $a) }}" onsubmit="return confirm('Hapus add-on ini?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 underline">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada add-on.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
