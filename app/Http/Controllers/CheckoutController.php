<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Tambahkan DB Transaction untuk keamanan data

class CheckoutController extends Controller
{
    public function index(Request $request, $id)
    {
        $item = Transaction::with(['details', 'travel_package', 'user'])
            ->where('users_id', Auth::id())
            ->findOrFail($id);

        $payment_methods = PaymentMethod::where('is_active', true)->get();

        return view('pages.checkout', compact('item', 'payment_methods'));
    }

    public function process(Request $request, $id)
    {
        $travel_package = TravelPackage::findOrFail($id);

        return DB::transaction(function () use ($id, $travel_package) {
            $transaction = Transaction::create([
                'travel_packages_id' => $id,
                'users_id' => Auth::id(),
                'additional_visa' => 0,
                'transaction_total' => $travel_package->price,
                'transaction_status' => 'IN_PROGRESS', 
            ]);

            TransactionDetail::create([
                'transactions_id' => $transaction->id,
                'username' => Auth::user()->username ?? Auth::user()->name,
                'nationality' => 'ID',
                'is_visa' => false,
                'doe_passport' => now()->addYears(5),
            ]);

            $this->updateTotalHarga($transaction->id); // Kirim ID saja agar lebih akurat

            return redirect()->route('checkout', $transaction->id);
        });
    }

    public function create(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'nationality' => 'required|string|max:2',
        ]);

        TransactionDetail::create([
            'transactions_id' => $id,
            'username' => $request->username,
            'nationality' => $request->nationality,
            'is_visa' => false,
            'doe_passport' => now()->addYears(5),
        ]);

        $this->updateTotalHarga($id);

        return redirect()->route('checkout', $id);
    }

    public function remove(Request $request, $id)
    {
        $detail = TransactionDetail::findOrFail($id);
        $transaction_id = $detail->transactions_id;

        $detail->delete();

        $this->updateTotalHarga($transaction_id);

        return redirect()->route('checkout', $transaction_id);
    }

    // Perbaikan Logika Update Total
    private function updateTotalHarga($transaction_id)
    {
        $transaction = Transaction::with(['details', 'travel_package'])->findOrFail($transaction_id);

        $price = (int) $transaction->travel_package->price;
        $count = $transaction->details->count();

        $total = $price * $count;

        $transaction->update([
            'transaction_total' => $total,
        ]);

        return $total;
    }

    public function success(Request $request, $id)
    {
        $transaction = Transaction::with(['details', 'travel_package'])->findOrFail($id);

        $total_bayar = $this->updateTotalHarga($id);

        $payment_method_id = $request->input('payment_methods_id');
        $payment_method = PaymentMethod::find($payment_method_id);

        if (! $payment_method) {
            $payment_method = PaymentMethod::where('is_active', true)->first();
        }

        $transaction->update([
            'transaction_status' => 'PENDING',
            'transaction_total' => $total_bayar,
        ]);

        return view('pages.success', [
            'transaction' => $transaction,
            'payment_method' => $payment_method,
        ]);
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        $item = Transaction::findOrFail($id);

        if ($request->file('payment_proof')) {
            $item->payment_proof = $request->file('payment_proof')->store('assets/payment', 'public');
            $item->save();
        }

        return redirect()->route('dashboard')->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}
