<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::latest()->get();
        return view('admin.fields.index', compact('fields'));
    }

    public function create()
    {
        return view('admin.fields.form', ['field' => new Field(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fields', 'public');
        }
        Field::create($data);
        return redirect()->route('admin.fields.index')->with('success', 'Lapangan ditambahkan.');
    }

    public function edit(Field $field)
    {
        return view('admin.fields.form', compact('field'));
    }

    public function update(Request $request, Field $field)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($field->image) {
                Storage::disk('public')->delete($field->image);
            }
            $data['image'] = $request->file('image')->store('fields', 'public');
        }
        $field->update($data);
        return redirect()->route('admin.fields.index')->with('success', 'Lapangan diperbarui.');
    }

    public function destroy(Field $field)
    {
        if ($field->image) {
            Storage::disk('public')->delete($field->image);
        }
        $field->delete();
        return back()->with('success', 'Lapangan dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'floor_type' => 'required|string|max:50',
            'price_per_hour' => 'required|integer|min:0',
            'peak_price_per_hour' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);
        return $data;
    }
}
