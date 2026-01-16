<?php

namespace App\Http\Controllers;

use App\Models\Transaction; // Penting: Agar sistem tahu tabel mana yang diakses
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Tambahkan ini jika nanti ingin menghapus foto lama

class TransactionController extends Controller
{
    // ... fungsi lainnya (index, create, dll)

    public function uploadProof(Request $request, $id) {
        $request->validate([
            'payment_proof' => 'required|image|max:2048'
        ]);

        $item = Transaction::findOrFail($id);
        
        // Simpan file ke folder storage/app/public/assets/payment_proof
        $item->payment_proof = $request->file('payment_proof')->store('assets/payment_proof', 'public');
        $item->save();

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah!');
    }
}