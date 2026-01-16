<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|min:5',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // CEK: Apakah user sudah pernah beli dan statusnya SUCCESS?
        $hasPurchased = Transaction::where('users_id', Auth::user()->id)
            ->where('travel_packages_id', $id)
            ->where('transaction_status', 'SUCCESS')
            ->exists();

        if (! $hasPurchased) {
            return redirect()->back()->with('error', 'Anda hanya bisa memberikan ulasan setelah menyelesaikan pembayaran untuk paket ini.');
        }

        // Simpan Review
        Review::create([
            'travel_packages_id' => $id,
            'users_id' => Auth::user()->id,
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        return redirect()->back()->with('success', 'Ulasan Anda berhasil dikirim!');
    }
}
