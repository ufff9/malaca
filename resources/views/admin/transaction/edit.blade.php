<x-app-layout>
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm font-medium text-gray-400">
                <li>
                    <a href="{{ route('admin.transaction.index') }}"
                        class="hover:text-indigo-600 transition">Transaksi</a>
                </li>
                <li>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </li>
                <li class="text-gray-700">Edit Status</li>
            </ol>
        </nav>
        <h2 class="text-3xl font-black text-gray-900">Transaksi #{{ $item->id }}</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Sisi Kiri: Form Update --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 p-8">
                <form action="{{ route('admin.transaction.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6 space-y-2">
                        <label class="text-sm font-bold text-gray-700 ml-1">Update Status</label>
                        <select name="transaction_status"
                            class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm font-bold text-gray-700">
                            <option value="PENDING" {{ $item->transaction_status == 'PENDING' ? 'selected' : '' }}>
                                PENDING</option>
                            <option value="SUCCESS" {{ $item->transaction_status == 'SUCCESS' ? 'selected' : '' }}>
                                SUCCESS</option>
                            <option value="CANCELLED" {{ $item->transaction_status == 'CANCELLED' ? 'selected' : '' }}>
                                CANCELLED</option>
                            <option value="FAILED" {{ $item->transaction_status == 'FAILED' ? 'selected' : '' }}>
                                FAILED</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition transform active:scale-95">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.transaction.index') }}"
                        class="block text-center mt-4 text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                        Kembali ke Daftar
                    </a>
                </form>
            </div>
        </div>

        {{-- Sisi Kanan: Detail & Bukti Bayar --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 h-full">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Informasi Transaksi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">Pelanggan</p>
                        <p class="font-bold text-gray-900 text-lg">{{ $item->user->name }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">Paket Wisata</p>
                        <p class="font-bold text-gray-900 text-lg">
                            {{ $item->travel_package->title ?? 'Paket Terhapus' }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">Total Pembayaran</p>
                        <p class="font-black text-indigo-600 text-xl">
                            @php
                                // Logic Fallback: Jika DB 0, hitung manual (Harga * Peserta)
                                $db_total = (int) $item->transaction_total;
                                $price = $item->travel_package->price ?? 0;
                                $count = $item->details->count() ?? 0;
                                $final_total = $db_total > 0 ? $db_total : $price * $count;
                            @endphp
                            Rp {{ number_format($final_total, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="space-y-3">
                        <p class="text-xs font-bold text-gray-400 uppercase">Bukti Bayar</p>
                        @if ($item->payment_proof)
                            <a href="{{ Storage::url($item->payment_proof) }}" target="_blank" class="group block">
                                <div
                                    class="relative overflow-hidden rounded-2xl w-full aspect-video bg-gray-100 border border-gray-200 shadow-inner">
                                    <img src="{{ Storage::url($item->payment_proof) }}"
                                        class="object-contain w-full h-full group-hover:scale-105 transition duration-500">
                                    <div
                                        class="absolute inset-0 bg-black/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                        <span
                                            class="bg-white/90 text-gray-900 px-3 py-1 rounded-full text-xs font-bold shadow-sm">Perbesar
                                            Gambar</span>
                                    </div>
                                </div>
                            </a>
                        @else
                            <div class="p-4 bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl text-center">
                                <p class="text-gray-400 italic text-sm font-medium">Belum ada bukti yang diunggah</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Tambahan: Daftar Peserta (Opsional tapi berguna untuk Admin) --}}
                <div class="mt-8 pt-8 border-t border-gray-50">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-4">Daftar Peserta
                        ({{ $item->details->count() }} Orang)</p>
                    <div class="space-y-2">
                        @foreach ($item->details as $detail)
                            <div class="flex justify-between items-center bg-gray-50 px-4 py-2 rounded-xl">
                                <span class="text-sm font-bold text-gray-700">{{ $detail->username }}</span>
                                <span
                                    class="text-[10px] bg-gray-200 text-gray-600 px-2 py-0.5 rounded-lg font-bold">{{ $detail->nationality }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
