<x-app-layout>
    {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-3xl font-black text-gray-900">Edit Paket Wisata</h2>
        <p class="text-gray-500 mt-1">Perbarui detail informasi untuk paket <strong>{{ $item->title }}</strong>.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        {{-- Tampilan Error Validasi --}}
        @if ($errors->any())
            <div class="p-6 bg-red-50 border-b border-red-100">
                <ul class="list-disc list-inside text-red-600 text-sm font-bold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.travel-package.update', $item->id) }}" method="POST" class="p-8 md:p-12 space-y-8">
            @csrf
            @method('PUT')

            {{-- Baris 1: Judul & Lokasi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Judul Paket</label>
                    <input type="text" name="title" value="{{ old('title', $item->title) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $item->location) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
            </div>

            {{-- Baris 2: Tentang Destinasi --}}
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700 ml-1">Tentang Destinasi</label>
                <textarea name="about" rows="4"
                    class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                    required>{{ old('about', $item->about) }}</textarea>
            </div>

            {{-- Baris 3: Fitur Pendukung --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Event Unggulan</label>
                    <input type="text" name="featured_event"
                        value="{{ old('featured_event', $item->featured_event) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Bahasa</label>
                    <input type="text" name="language" value="{{ old('language', $item->language) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Makanan</label>
                    <input type="text" name="foods" value="{{ old('foods', $item->foods) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                </div>
            </div>

            {{-- Baris 4: Detail Teknis --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Tgl Keberangkatan</label>
                    <input type="date" name="departure_date"
                        value="{{ old('departure_date', $item->departure_date) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Durasi</label>
                    <input type="text" name="duration" value="{{ old('duration', $item->duration) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Tipe</label>
                    <input type="text" name="type" value="{{ old('type', $item->type) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Harga (Angka Asli)</label>
                    {{-- Kita panggil $item->getRawOriginal('price') jika harga di model terlanjur di-format --}}
                    <input type="number" name="price" value="{{ old('price', $item->getRawOriginal('price')) }}"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-6 pt-8 border-t border-gray-50">
                <a href="{{ route('admin.travel-package.index') }}"
                    class="text-gray-400 font-bold hover:text-gray-600 transition">
                    Batal
                </a>
                <button type="submit"
                    class="bg-orange-500 text-white px-12 py-4 rounded-2xl font-black shadow-lg shadow-orange-100 hover:bg-orange-600 transition transform active:scale-95">
                    Update Paket
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
