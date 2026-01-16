<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4">
            {{-- PERBAIKAN: Form utama membungkus seluruh grid agar semua input terkirim --}}
            <form action="{{ route('checkout_success', $item->id) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-6">
                        {{-- 1. DATA PEMESAN --}}
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                            <h3 class="text-lg font-bold mb-4">1. Data Pemesan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase">Nama Lengkap</label>
                                    <input type="text" value="{{ Auth::user()->name }}"
                                        class="w-full border-gray-200 rounded-xl bg-gray-50" readonly>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase">Email</label>
                                    <input type="email" value="{{ Auth::user()->email }}"
                                        class="w-full border-gray-200 rounded-xl bg-gray-50" readonly>
                                </div>
                            </div>
                        </div>

                        {{-- 2. DATA ANGGOTA ROMBONGAN --}}
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                            <h3 class="text-lg font-bold mb-4">2. Anggota Rombongan</h3>

                            <div class="space-y-2 mb-4">
                                @foreach ($item->details as $detail)
                                    <div
                                        class="flex justify-between items-center p-3 bg-indigo-50 rounded-xl border border-indigo-100">
                                        <span class="font-bold text-indigo-900">{{ $detail->username }}
                                            ({{ $detail->nationality }})</span>
                                        {{-- Tombol Hapus --}}
                                        <button type="button"
                                            onclick="event.preventDefault(); document.getElementById('remove-{{ $detail->id }}').submit();"
                                            class="text-red-500 hover:text-red-700 font-bold text-sm">
                                            Hapus
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Input Tambah Anggota --}}
                            <div class="flex gap-2 p-4 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                                <input type="text" id="add_name" placeholder="Nama Anggota Baru"
                                    class="flex-1 border-gray-200 rounded-xl">
                                <button type="button" onclick="addNewMember()"
                                    class="bg-gray-900 text-white px-6 rounded-xl font-bold">Tambah</button>
                            </div>
                        </div>

                        {{-- 3. METODE PEMBAYARAN --}}
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                            <h3 class="text-lg font-bold mb-4">3. Pilih Pembayaran</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach ($payment_methods as $payment)
                                    <label class="cursor-pointer group">
                                        {{-- PERBAIKAN: Pastikan name="payment_methods_id" berada di dalam form utama --}}
                                        <input type="radio" name="payment_methods_id" value="{{ $payment->id }}"
                                            class="hidden peer" required>
                                        <div
                                            class="p-4 border-2 border-gray-100 rounded-2xl text-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition">
                                            <img src="{{ Storage::url($payment->image) }}" class="h-6 mx-auto mb-1">
                                            <p
                                                class="text-[10px] font-black uppercase text-gray-400 group-hover:text-indigo-600">
                                                {{ $payment->name }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- RINGKASAN BIAYA --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 sticky top-10">
                            <h3 class="font-bold text-gray-900 mb-6 border-b pb-4">Ringkasan Biaya</h3>
                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between text-gray-500">
                                    <span>Harga Paket</span>
                                    <span>Rp {{ number_format((int) $item->travel_package->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-gray-500">
                                    <span>Jumlah Orang</span>
                                    <span>{{ $item->details->count() }} Orang</span>
                                </div>
                                <div
                                    class="flex justify-between items-center pt-4 border-t border-gray-100 text-gray-900">
                                    <span class="font-bold whitespace-nowrap">Total Tagihan</span>
                                    <span class="font-black text-right text-indigo-600">
                                        @php
                                            $total = (int) $item->travel_package->price * $item->details->count();
                                        @endphp
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- PERBAIKAN: Hapus tag <form> di sini karena sudah dibungkus di paling atas --}}
                            <button type="submit"
                                class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black shadow-lg hover:bg-indigo-700 transition">
                                Konfirmasi Pemesanan
                            </button>
                        </div>
                    </div>
                </div>
            </form> {{-- Penutup Form Utama --}}
        </div>
    </div>

    {{-- Form Hidden (Tetap di luar form utama) --}}
    <form id="addMemberForm" action="{{ route('checkout-create', $item->id) }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="username" id="hidden_username">
        <input type="hidden" name="nationality" value="ID">
    </form>

    @foreach ($item->details as $detail)
        <form id="remove-{{ $detail->id }}" action="{{ route('checkout-remove', $detail->id) }}" method="POST"
            class="hidden">
            @csrf @method('DELETE')
        </form>
    @endforeach

    <script>
        function addNewMember() {
            const name = document.getElementById('add_name').value;
            if (name) {
                document.getElementById('hidden_username').value = name;
                document.getElementById('addMemberForm').submit();
            } else {
                alert("Silakan masukkan nama anggota.");
            }
        }
    </script>
</x-app-layout>
    