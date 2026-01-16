<x-app-layout>
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-black text-gray-900">Gallery Foto</h2>
            <p class="text-gray-500 mt-1">Daftar dokumentasi visual destinasi Malaca Tour.</p>
        </div>
        <div>
            <a href="{{ route('admin.gallery.create') }}"
                class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Foto
            </a>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            ID</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Paket Wisata</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Gambar</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($items as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-5 text-sm font-bold text-gray-900">#{{ $item->id }}</td>
                            <td class="px-6 py-5">
                                <div class="text-sm font-bold text-gray-900">
                                    {{ $item->travel_package?->title ?? 'Paket Terhapus' }}
                                </div>
                                <div class="text-xs text-indigo-500 font-medium">
                                    {{ $item->travel_package?->location ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="w-32 h-20 rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                                    <img src="{{ Storage::url($item->image) }}"
                                        class="w-32 h-20 rounded-xl object-cover shadow-sm border border-gray-100"
                                        alt="Gallery">
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.gallery.edit', $item->id) }}"
                                        class="p-2 text-orange-500 hover:bg-orange-50 rounded-xl transition"
                                        title="Edit Foto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('delete')
                                        <button type="submit"
                                            class="p-2 text-red-500 hover:bg-red-50 rounded-xl transition"
                                            onclick="return confirm('Yakin ingin menghapus foto ini?')">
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
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-gray-400 italic">Belum ada foto galeri yang diunggah.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
