<?php

namespace App\Http\Controllers;

class GalleryController extends Controller
{
    public function index()
    {
        $items = \App\Models\Gallery::with(['travel_package'])
            ->latest()
            ->get()
            ->unique('travel_packages_id'); // Menampilkan 1 foto per paket

        return view('pages.gallery', compact('items')); // Nama variabel harus sama dengan di Blade
    }
}
