<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $items = Transaction::with(['details', 'travel_package.galleries'])
            ->where('users_id', Auth::user()->id)
            ->whereIn('transaction_status', ['PENDING', 'SUCCESS', 'CANCELLED', 'FAILED']) // Kecualikan 'CART'
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('items'));
    }

    public function uploadProof(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        // 2. Cari Transaksi
        $item = Transaction::findOrFail($id);

        // 3. Simpan File
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('assets/payment', 'public');

            // Update Database
            $item->update([
                'payment_proof' => $path,
            ]);

            return redirect()->route('dashboard')->with('success', 'Bukti pembayaran berhasil diunggah!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah file.');
    }

    public function downloadTicket(Request $request, $id)
    {
        // Cari transaksi milik user login
        $item = Transaction::with(['details', 'travel_package', 'user'])
            ->where('users_id', Auth::id())
            ->findOrFail($id);

        // Render PDF menggunakan file yang ada di folder pages sesuai gambar Anda
        $pdf = Pdf::loadView('pages.pdf-ticket', compact('item'));

        return $pdf->download('E-Ticket-'.$item->id.'.pdf');
    }
}
