<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        // Menggunakan latest() agar foto terbaru muncul di atas
        $items = Gallery::with(['travel_package'])->latest()->get();

        return view('admin.gallery.index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        $travel_packages = TravelPackage::all();

        return view('admin.gallery.create', compact('travel_packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'travel_packages_id' => 'required|exists:travel_packages,id',
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:20480',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('assets/gallery', 'public');

                \App\Models\Gallery::create([
                    'travel_packages_id' => $request->travel_packages_id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Berhasil upload banyak foto!');
    }

    public function edit(string $id)
    {
        $item = Gallery::findOrFail($id);
        $travel_packages = TravelPackage::all();

        return view('admin.gallery.edit', compact('item', 'travel_packages'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'travel_packages_id' => 'required|integer|exists:travel_packages,id',
            'image' => 'nullable|image|max:20480', // Foto utama
            'add_images.*' => 'image|max:20480',  // Foto-foto tambahan
        ]);

        $item = Gallery::findOrFail($id);

        // 1. Logika Update Foto Utama
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image')->store('assets/gallery', 'public');
        }
        $item->travel_packages_id = $request->travel_packages_id;
        $item->save();

        // 2. Logika Tambah Foto-Foto Baru (Jika ada)
        if ($request->hasFile('add_images')) {
            foreach ($request->file('add_images') as $new_image) {
                $path = $new_image->store('assets/gallery', 'public');

                // Simpan sebagai baris BARU di tabel gallery
                Gallery::create([
                    'travel_packages_id' => $request->travel_packages_id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil diperbarui dan foto baru telah ditambahkan!');
    }

    public function destroy(string $id)
    {
        $item = Gallery::findOrFail($id);

        // Hapus file fisik sebelum menghapus record database
        if (Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Foto Berhasil Dihapus');
    }
}
