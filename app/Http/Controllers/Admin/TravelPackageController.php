<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TravelPackageRequest;
use App\Models\TravelPackage;
use Illuminate\Support\Str;

class TravelPackageController extends Controller
{
    public function index()
    {
        $items = TravelPackage::all();

        return view('admin.travel-package.index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        return view('admin.travel-package.create');
    }

    public function store(TravelPackageRequest $request)
    {
        $data = $request->all();

        // Membuat slug otomatis dari judul
        $data['slug'] = Str::slug($request->title);

        // Memastikan semua data tersimpan (termasuk duration, language, foods)
        TravelPackage::create($data);

        return redirect()->route('admin.travel-package.index')
            ->with('success', 'Paket Wisata Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $item = TravelPackage::findOrFail($id);

        return view('admin.travel-package.edit', compact('item'));
    }

    public function update(TravelPackageRequest $request, $id)
    {
        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        $item = TravelPackage::findOrFail($id);

        // Update data termasuk kolom duration yang baru ditambahkan
        $item->update($data);

        return redirect()->route('admin.travel-package.index')
            ->with('success', 'Paket Wisata Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $item = TravelPackage::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.travel-package.index')
            ->with('success', 'Paket Wisata Berhasil Dihapus');
    }

    public function show($slug)
    {
        $item = TravelPackage::with(['galleries'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.detail', [
            'item' => $item,
        ]);
    }
}
