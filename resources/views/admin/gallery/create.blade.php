<x-app-layout>
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h2 class="text-3xl font-black text-gray-900">Tambah Foto Galeri</h2>
        <p class="text-gray-500 mt-1">Tambahkan dokumentasi foto untuk paket wisata tertentu.</p>
    </div>

    {{-- Card Form --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="p-10">
            @csrf

            {{-- Menampilkan Error Validasi jika ada --}}
            @if ($errors->any())
                <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-2xl">
                    <ul class="list-disc list-inside text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-8">
                {{-- Dropdown Pilih Paket --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Pilih Paket Wisata</label>
                    <select name="travel_packages_id"
                        class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm"
                        required>
                        <option value="">--- Pilih Paket Wisata ---</option>
                        @foreach ($travel_packages as $travel_package)
                            <option value="{{ $travel_package->id }}"
                                {{ old('travel_packages_id') == $travel_package->id ? 'selected' : '' }}>
                                {{ $travel_package->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Input File (DIUBAH MENJADI MULTIPLE) --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Unggah Gambar (Bisa pilih banyak)</label>
                    <div class="relative group">
                        {{-- Perhatikan name="images[]" dan atribut multiple --}}
                        <input type="file" name="images[]" multiple accept="image/*"
                            class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer"
                            required>
                    </div>
                    <div class="flex flex-col gap-1 ml-1">
                        <p class="text-xs text-gray-400 italic">* Format: JPG, PNG, WEBP (Maks 20MB)</p>
                        <p class="text-xs text-indigo-500 font-semibold">💡 Tips: Tahan tombol Ctrl / Cmd untuk memilih
                            lebih dari 1 foto sekaligus.</p>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="mt-10 flex items-center justify-end gap-4">
                <a href="{{ route('admin.gallery.index') }}"
                    class="px-8 py-4 font-bold text-gray-400 hover:text-gray-600 transition">
                    Batal
                </a>
                <button type="submit"
                    class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition transform active:scale-95">
                    Simpan Semua Foto
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
