<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use Illuminate\Http\Request;

class AddonController extends Controller
{
    public function index()
    {
        $addons = Addon::orderBy('name')->get();
        return view('admin.addons.index', compact('addons'));
    }

    public function create()
    {
        return view('admin.addons.form', ['addon' => new Addon(['is_active' => true, 'max_qty' => 10])]);
    }

    public function store(Request $request)
    {
        Addon::create($this->validated($request));
        return redirect()->route('admin.addons.index')->with('success', 'Add-on ditambahkan.');
    }

    public function edit(Addon $addon)
    {
        return view('admin.addons.form', compact('addon'));
    }

    public function update(Request $request, Addon $addon)
    {
        $addon->update($this->validated($request));
        return redirect()->route('admin.addons.index')->with('success', 'Add-on diperbarui.');
    }

    public function destroy(Addon $addon)
    {
        $addon->delete(); // riwayat booking tetap aman (nama & harga disimpan di booking_addons)
        return back()->with('success', 'Add-on dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'max_qty' => 'required|integer|min:1|max:50',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
