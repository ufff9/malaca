<?php

namespace App\Http\Controllers;

use App\Models\TravelPackage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $items = TravelPackage::with(['galleries'])->get();

        // PERBAIKAN: Jika file ada di resources/views/pages/home.blade.php
        // Gunakan 'pages.home'. Jika di luar folder pages, gunakan 'home'.
        return view('pages.home', compact('items'));
    }

    public function detail(Request $request, $slug)
    {
        $item = TravelPackage::with(['galleries'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.detail', [
            'item' => $item
        ]);
    }
    

    public function explore(Request $request)
    {
        // Mengambil keyword dari input 'keyword'
        $keyword = $request->input('keyword');

        // Query dasar
        $query = \App\Models\TravelPackage::with(['galleries']);

        // Jika ada keyword, filter berdasarkan judul atau lokasi
        if ($keyword) {
            $query->where('title', 'like', '%'.$keyword.'%')
                ->orWhere('location', 'like', '%'.$keyword.'%');
        }

        $items = $query->get();

        return view('pages.explore', [
            'items' => $items,
            'keyword' => $keyword, // Kirim balik keyword untuk ditampilkan di input
        ]);
    }
}
