<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {

        $items = Transaction::with(['details', 'travel_package', 'user'])
            ->whereNotIn('transaction_status', ['IN_PROGRESS', 'CART']) 
            ->where('transaction_total', '>', 0) 
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.transaction.index', compact('items'));
    }

    public function edit($id)
    {
        $item = Transaction::findOrFail($id);

        return view('admin.transaction.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'transaction_status' => 'required|string|in:IN_PROGRESS,PENDING,SUCCESS,CANCEL,FAILED',
        ]);

        $item = Transaction::findOrFail($id);
        $item->transaction_status = $request->transaction_status;
        $item->save();

        return redirect()->route('admin.transaction.index')->with('success', 'Status Transaksi Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $item = Transaction::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.transaction.index');
    }

    public function setStatus(Request $request, $id, $status)
    {
        // Validasi status yang diperbolehkan
        $allowedStatus = ['PENDING', 'SUCCESS', 'CANCELLED', 'FAILED'];
        if (! in_array($status, $allowedStatus)) {
            abort(404);
        }

        $item = Transaction::findOrFail($id);
        $item->transaction_status = $status;
        $item->save();

        return redirect()->route('admin.transaction.index')
            ->with('success', 'Status transaksi berhasi diperbarui menjadi '.$status);
    }

    public function show($id)
    {
        $item = Transaction::with(['details', 'travel_package', 'user'])->findOrFail($id);

        return view('pages.admin.transaction.detail', [
            'item' => $item,
        ]);
    }
}
