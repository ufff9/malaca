<x-app-layout>
    <div class="mb-8 flex justify-between items-start">
        <div>
            <h2 class="text-3xl font-black text-gray-900">Daftar Transaksi</h2>
            <p class="text-gray-500 mt-1">Pantau dan verifikasi pembayaran dari pelanggan secara real-time.</p>
        </div>
        <div class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-2xl font-bold text-sm">
            Total: {{ $items->count() }} Transaksi
        </div>
    </div>

    {{-- Alert Notifikasi --}}
    @if (session('success'))
        <div
            class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 font-medium rounded-2xl shadow-sm flex items-center animate-fade-in">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Paket Wisata</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Nama Pembeli</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Total Bayar</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">
                            Bukti Bayar</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Status</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">
                            Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($items as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            {{-- Paket Wisata --}}
                            <td class="px-6 py-5">
                                <div class="text-sm font-bold text-gray-900 leading-tight">
                                    {{ $item->travel_package->title ?? 'Paket Terhapus' }}
                                </div>
                            </td>

                            {{-- Nama Pembeli --}}
                            <td class="px-6 py-5">
                                <div class="text-sm text-gray-600 font-medium">{{ $item->user->name }}</div>
                                <div class="text-[10px] text-gray-400 italic">ID: #{{ $item->id }}</div>
                            </td>

                            {{-- Total Bayar (Fix Logic 0) --}}
                            <td class="px-6 py-5">
                                <div class="text-sm font-black text-indigo-700">
                                    @php
                                        // Proteksi: Jika kolom DB adalah 0 atau null, hitung dari (Harga Paket * Jumlah Orang)
                                        $db_total = (int) $item->transaction_total;
                                        $manual_calc =
                                            ($item->travel_package->price ?? 0) * ($item->details->count() ?? 0);
                                        $final_total = $db_total > 0 ? $db_total : $manual_calc;
                                    @endphp
                                    Rp {{ number_format($final_total, 0, ',', '.') }}
                                </div>
                            </td>

                            {{-- Bukti Bayar --}}
                            <td class="px-6 py-5 text-center">
                                @if ($item->payment_proof)
                                    <a href="{{ Storage::url($item->payment_proof) }}" target="_blank"
                                        class="inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black hover:bg-indigo-100 transition border border-indigo-100 uppercase tracking-tighter">
                                        Validasi Gambar
                                    </a>
                                @else
                                    <span
                                        class="px-3 py-1.5 bg-gray-50 text-gray-300 rounded-lg text-[10px] italic font-bold border border-gray-100">Belum
                                        Ada</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-5">
                                <span
                                    class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-full 
                                    {{ $item->transaction_status == 'SUCCESS' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $item->transaction_status == 'PENDING' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $item->transaction_status == 'CANCELLED' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $item->transaction_status == 'FAILED' ? 'bg-gray-100 text-gray-700' : '' }}">
                                    {{ $item->transaction_status }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-5">
                                <div class="flex justify-center gap-2">
                                    @if ($item->transaction_status == 'PENDING')
                                        <a href="{{ route('admin.transaction-set-status', [$item->id, 'SUCCESS']) }}"
                                            class="p-2.5 bg-green-50 text-green-600 rounded-xl hover:bg-green-600 hover:text-white transition shadow-sm border border-green-100"
                                            onclick="return confirm('Setujui transaksi ini?')" title="Setujui">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.transaction.edit', $item->id) }}"
                                        class="p-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition shadow-sm border border-blue-100"
                                        title="Edit Manual">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.transaction.destroy', $item->id) }}" method="POST"
                                        class="inline">
                                        @csrf @method('delete')
                                        <button
                                            class="p-2.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition shadow-sm border border-red-100"
                                            onclick="return confirm('Hapus transaksi permanen?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-100 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-gray-400 italic font-medium">Belum ada data transaksi.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
