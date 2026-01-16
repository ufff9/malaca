<x-app-layout>
    {{-- 
        Cukup tulis isinya saja. 
        Sidebar dan div flex sudah diatur di file layouts/app.blade.php 
    --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-black text-gray-900">Paket Wisata</h2>
            <p class="text-gray-500 mt-1">Kelola destinasi dan paket tour Malaca Tour.</p>
        </div>
        <div>
            <a href="{{ route('admin.travel-package.create') }}"
                class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Paket
            </a>
        </div>
    </div>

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
                            Judul</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Lokasi</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Tipe</th>
                        <th
                            class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            Harga</th>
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
                                <div class="text-sm font-bold text-gray-900">{{ $item->title }}</div>
                                <div class="text-xs text-gray-400">{{ $item->slug }}</div>
                            </td>
                            <td class="px-6 py-5 text-sm text-gray-600 italic">{{ $item->location }}</td>
                            <td class="px-6 py-5">
                                <span
                                    class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100">
                                    {{ $item->type }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-sm font-black text-indigo-700">{{ $item->price }}</td>
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.travel-package.edit', $item->id) }}"
                                        class="p-2 text-orange-500 hover:bg-orange-50 rounded-xl transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.travel-package.destroy', $item->id) }}" method="POST"
                                        class="inline">
                                        @csrf @method('delete')
                                        <button class="p-2 text-red-500 hover:bg-red-50 rounded-xl transition"
                                            onclick="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data paket
                                wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
