<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    // Menampilkan daftar perlengkapan
    public function index()
    {
        $equipments = Equipment::all();

        return view('admin.perlengkapan.index', compact('equipments'));
    }

    // Menampilkan formulir tambah barang
    public function create()
    {
        return view('admin.perlengkapan.create');
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'price_per_day' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('perlengkapan', 'public');
        }

        Equipment::create($data);

        return redirect('/admin/perlengkapan')
            ->with('success', 'Perlengkapan berhasil ditambahkan!');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        $equipment = Equipment::findOrFail($id);

        return view('admin.perlengkapan.edit', compact('equipment'));
    }

    // Memperbarui data barang
    public function update(Request $request, $id)
    {
        $equipment = Equipment::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'price_per_day' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }

            $data['image'] = $request->file('image')
                ->store('perlengkapan', 'public');
        }

        $equipment->update($data);

        return redirect('/admin/perlengkapan')
            ->with('success', 'Perlengkapan berhasil diperbarui!');
    }

    // Menghapus barang
    public function destroy($id)
    {
        $equipment = Equipment::findOrFail($id);

        if ($equipment->image) {
            Storage::disk('public')->delete($equipment->image);
        }

        $equipment->delete();

        return redirect('/admin/perlengkapan')
            ->with('success', 'Perlengkapan berhasil dihapus!');
    }
}
