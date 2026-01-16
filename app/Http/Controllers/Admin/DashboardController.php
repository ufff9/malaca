<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TravelPackage;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data statistik
        $travel_package = TravelPackage::count();
        $transaction_success = Transaction::whereIn('transaction_status', ['SUCCESS', 'Success'])->count();
        $transaction_pending = Transaction::whereIn('transaction_status', ['PENDING', 'Pending'])->count();

        // Menghitung revenue (angka murni)
        $revenue_raw = Transaction::whereIn('transaction_status', ['SUCCESS', 'Success'])->sum('transaction_total');

        // PERBAIKAN: Mengarah ke resources/views/admin/dashboard.blade.php
        return view('admin.dashboard', [
            'travel_package' => $travel_package,
            'transaction_success' => $transaction_success,
            'transaction_pending' => $transaction_pending,
            'revenue' => 'Rp '.number_format($revenue_raw, 0, ',', '.'),
        ]);
    }
}
