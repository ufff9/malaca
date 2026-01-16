<x-app-layout>
    <div class="pt-28 pb-20 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Messages untuk Notifikasi Sukses/Error --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-500 text-white rounded-2xl font-bold shadow-lg flex items-center"
                    data-aos="fade-down">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Header Section --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4" data-aos="fade-up">
                <div>
                    <h2 class="text-3xl font-black text-gray-900">Dashboard Saya</h2>
                    <p class="text-gray-500 font-medium">Selamat datang kembali, {{ Auth::user()->name }}!</p>
                </div>
                <a href="{{ route('explore') }}"
                    class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                    Cari Paket Wisata Baru
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6">
                {{-- Loop Transaksi --}}
                @forelse ($items as $item)
                    <div class="bg-white p-6 md:p-8 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-8 transition hover:shadow-md"
                        data-aos="fade-up">

                        {{-- Thumbnail Paket --}}
                        <div class="w-full md:w-56 h-36 flex-shrink-0 overflow-hidden rounded-[1.5rem] relative group">
                            <img src="{{ $item->travel_package->galleries->count() ? Storage::url($item->travel_package->galleries->first()->image) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop' }}"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            <div
                                class="absolute top-3 left-3 px-3 py-1 bg-white/90 backdrop-blur rounded-full shadow-sm">
                                <span
                                    class="text-[10px] font-bold text-indigo-600 uppercase">{{ $item->travel_package->location }}</span>
                            </div>
                        </div>

                        {{-- Info Transaksi --}}
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-xl font-extrabold text-gray-900 mb-1">{{ $item->travel_package->title }}
                            </h3>
                            <p class="text-gray-400 text-sm font-medium mb-4">Dipesan pada
                                {{ $item->created_at->format('d M Y') }}</p>

                            <div class="flex flex-wrap justify-center md:justify-start gap-6">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Bayar
                                    </p>
                                    <p class="font-bold text-indigo-600">
                                        @php
                                            // FIX TOTAL 0: Jika di DB 0, hitung (Harga x Peserta)
                                            $total_tampilan = (int) $item->transaction_total;
                                            if ($total_tampilan == 0 && $item->travel_package) {
                                                $total_tampilan =
                                                    $item->travel_package->price * $item->details->count();
                                            }
                                        @endphp
                                        IDR {{ number_format($total_tampilan, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</p>
                                    <span
                                        class="inline-block mt-1 px-3 py-1 rounded-full text-[10px] font-black uppercase
                                        {{ $item->transaction_status == 'PENDING' ? 'bg-orange-100 text-orange-600' : '' }}
                                        {{ $item->transaction_status == 'SUCCESS' ? 'bg-green-100 text-green-600' : '' }}
                                        {{ $item->transaction_status == 'CANCELLED' ? 'bg-red-100 text-red-600' : '' }}
                                        {{ $item->transaction_status == 'IN_PROGRESS' ? 'bg-blue-100 text-blue-600' : '' }}">
                                        {{ $item->transaction_status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Action Area (Upload & Tiket) --}}
                        {{-- Bagian Action Area yang diperbaiki --}}
                        <div class="w-full md:w-auto flex flex-col gap-3">

                            {{-- 1. Status PENDING: User harus upload bukti --}}
                            @if ($item->transaction_status == 'PENDING')
                                @if (!$item->payment_proof)
                                    <form action="{{ route('transaction.upload', $item->id) }}" method="POST"
                                        enctype="multipart/form-data" id="form-upload-{{ $item->id }}">
                                        @csrf
                                        <input type="file" name="payment_proof" id="upload-{{ $item->id }}"
                                            class="hidden"
                                            onchange="document.getElementById('form-upload-{{ $item->id }}').submit()">
                                        <label for="upload-{{ $item->id }}"
                                            class="cursor-pointer inline-flex items-center justify-center w-full md:w-44 bg-orange-500 hover:bg-orange-600 text-white px-6 py-4 rounded-2xl font-bold text-sm transition shadow-lg shadow-orange-100">
                                            Upload Bukti Bayar
                                        </label>
                                    </form>
                                @else
                                    <button disabled
                                        class="w-full md:w-44 bg-gray-100 text-gray-400 px-6 py-4 rounded-2xl font-bold text-sm flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Verifikasi Admin
                                    </button>
                                @endif
                            @endif

                            {{-- 2. Status SUCCESS: User bisa download tiket --}}
                            @if ($item->transaction_status == 'SUCCESS')
                                <a href="{{ route('dashboard.ticket', $item->id) }}"
                                    class="inline-flex items-center justify-center w-full md:w-44 bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-2xl font-bold text-sm transition shadow-lg shadow-green-100">
                                    Download Tiket
                                </a>
                            @endif

                            {{-- 3. Link Detail Paket --}}
                            <a href="{{ route('detail', $item->travel_package->slug) }}"
                                class="text-center text-xs font-bold text-gray-400 hover:text-indigo-600 transition">
                                Lihat Detail Paket
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Empty State jika tidak ada transaksi --}}
                    <div class="bg-white p-20 rounded-[3rem] text-center border-2 border-dashed border-gray-100"
                        data-aos="zoom-in">
                        <img src="https://illustrations.popsy.co/gray/work-from-home.svg"
                            class="w-64 mx-auto mb-8 opacity-50">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum ada petualangan</h3>
                        <p class="text-gray-500 mb-8">Riwayat transaksi Anda akan muncul di sini setelah pemesanan.</p>
                        <a href="{{ route('explore') }}"
                            class="inline-flex bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition">
                            Mulai Cari Paket
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
