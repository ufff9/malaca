<x-app-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-black text-gray-900">Edit & Tambah Foto</h2>
        <p class="text-gray-500 mt-1">Update foto lama atau tambahkan koleksi foto baru untuk paket ini.</p>
    </div>

    <div class="max-w-4xl bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.gallery.update', $item->id) }}" method="POST" enctype="multipart/form-data"
            class="p-10 space-y-8">
            @csrf
            @method('PUT')

            {{-- Info Paket (Locked) --}}
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700 ml-1">Paket Wisata</label>
                <select name="travel_packages_id"
                    class="w-full px-6 py-4 rounded-2xl bg-gray-100 border-none cursor-not-allowed" readonly>
                    <option value="{{ $item->travel_packages_id }}">{{ $item->travel_package->title }}</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-b pb-8">
                {{-- Foto Lama --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Ganti Foto Utama (Lama)</label>
                    <img src="{{ Storage::url($item->image) }}"
                        class="w-full h-48 object-cover rounded-3xl border mb-4">
                    <input type="file" name="image"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700">
                </div>

                {{-- Bagian Tambah Foto Baru --}}
                <div class="space-y-4">
                    <label class="text-sm font-bold text-gray-700 ml-1">Tambahkan Foto-Foto Baru</label>
                    <div id="additional-inputs" class="space-y-3">
                        {{-- Input baru akan muncul di sini --}}
                    </div>

                    <button type="button" onclick="addInput()"
                        class="w-full py-3 border-2 border-dashed border-indigo-200 rounded-2xl text-indigo-600 font-bold hover:bg-indigo-50 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        Tambah Baris Foto
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.gallery.index') }}" class="font-bold text-gray-400">Batal</a>
                <button type="submit"
                    class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black shadow-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        function addInput() {
            const container = document.getElementById('additional-inputs');
            const div = document.createElement('div');
            div.className = 'flex items-center gap-2 animate-fadeIn';
            div.innerHTML = `
                <input type="file" name="add_images[]" class="flex-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-gray-100 file:text-gray-700" required>
                <button type="button" onclick="this.parentElement.remove()" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2"/></svg>
                </button>
            `;
            container.appendChild(div);
        }
    </script>
</x-app-layout>
