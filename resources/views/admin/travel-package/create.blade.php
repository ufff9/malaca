<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-black text-gray-900">Tambah Paket Wisata</h2>
        <p class="text-gray-500 mt-1">Lengkapi informasi paket untuk menarik minat wisatawan.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        {{-- Pesan Error Validasi --}}
        @if ($errors->any())
            <div class="p-6 bg-red-50 border-b border-red-100">
                <ul class="list-disc list-inside text-red-600 text-sm font-bold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.travel-package.store') }}" method="POST" class="p-10 space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Judul Paket --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Judul Paket</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: Eksplorasi Keindahan Labuan Bajo" required>
                </div>
                {{-- Lokasi --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: NTT, Indonesia" required>
                </div>
            </div>

            {{-- Tentang Destinasi --}}
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700 ml-1">Tentang Destinasi</label>
                <textarea name="about" rows="4"
                    class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                    placeholder="Deskripsikan keunikan destinasi ini..." required>{{ old('about') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Featured Event --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Event Unggulan</label>
                    <input type="text" name="featured_event" value="{{ old('featured_event') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: Dinner on Boat">
                </div>
                {{-- Language --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Bahasa</label>
                    <input type="text" name="language" value="{{ old('language') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: Indonesia, English">
                </div>
                {{-- Foods --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Makanan</label>
                    <input type="text" name="foods" value="{{ old('foods') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: Seafood, Local Cuisine">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                {{-- Departure Date --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Tgl Keberangkatan</label>
                    <input type="date" name="departure_date" value="{{ old('departure_date') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
                {{-- Duration --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Durasi Wisata</label>
                    <input type="text" name="duration" value="{{ old('duration') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: 3D 2N" required>
                </div>
                {{-- Type --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Tipe</label>
                    <input type="text" name="type" value="{{ old('type') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="Contoh: Open Trip" required>
                </div>
                {{-- Price --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Harga (IDR)</label>
                    <input type="number" name="price" value="{{ old('price') }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        placeholder="850000" required>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-end gap-4 pt-8 border-t border-gray-50">
                <a href="{{ route('admin.travel-package.index') }}"
                    class="font-bold text-gray-400 hover:text-gray-600 transition">Batal</a>
                <button type="submit"
                    class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition transform active:scale-95">
                    Simpan Paket
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
