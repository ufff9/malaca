<x-app-layout>
    <div class="py-20 bg-gray-50">
        <div class="max-w-2xl mx-auto px-4 text-center">
            {{-- Ikon Sukses --}}
            <div class="mb-8">
                <div
                    class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto shadow-sm">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-4xl font-black text-gray-900 mb-4">Pemesanan Berhasil!</h2>
            <p class="text-lg text-gray-500 mb-10">
                Instruksi pembayaran telah kami siapkan di bawah ini. Mohon selesaikan pembayaran agar pesanan Anda
                segera kami proses.
            </p>

            {{-- Kartu Instruksi Pembayaran --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8 text-left">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Detail Pembayaran</h3>

                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">Metode Pembayaran</p>
                        <p class="text-lg font-bold text-gray-900">{{ $payment_method->name }}</p>
                    </div>
                    <img src="{{ Storage::url($payment_method->image) }}" class="h-8">
                </div>

                <div class="mb-6">
                    <p class="text-xs text-gray-400 uppercase font-bold mb-1">Nomor Rekening</p>
                    <div class="flex items-center gap-3">
                        <h3 class="text-2xl font-black text-indigo-600 tracking-wider">{{ $payment_method->number }}
                        </h3>
                        <span
                            class="text-[10px] bg-indigo-50 text-indigo-600 px-2 py-1 rounded font-bold uppercase">Salin</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1 italic">Atas Nama:
                        <strong>{{ $payment_method->owner }}</strong>
                    </p>
                </div>

                <div class="pt-6 border-t border-gray-100">
                    <p class="text-xs text-gray-400 uppercase font-bold mb-1">Total yang Harus Dibayar</p>
                    <p class="text-3xl font-black text-gray-900">
                        @php
                            $total_tampilan = (int) $transaction->transaction_total;
                            if ($total_tampilan == 0) {
                                $total_tampilan =
                                    (int) $transaction->travel_package->price * $transaction->details->count();
                            }
                        @endphp
                        Rp {{ number_format($total_tampilan, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('dashboard') }}"
                    class="bg-indigo-600 text-white py-4 rounded-2xl font-black shadow-lg hover:bg-indigo-700 transition">
                    Lihat Pesanan Saya
                </a>
                <a href="{{ route('home') }}"
                    class="bg-white text-gray-900 py-4 rounded-2xl font-black border border-gray-200 hover:bg-gray-50 transition">
                    Kembali ke Beranda
                </a>
            </div>

            <p class="mt-8 text-sm text-gray-400">
                Butuh bantuan? <a href="#" class="text-indigo-600 font-bold">Hubungi Customer Service</a>
            </p>
        </div>
    </div>
</x-app-layout>
