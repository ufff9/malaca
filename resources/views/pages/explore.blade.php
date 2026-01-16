<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Seluruh Paket Wisata') }}
        </h2>
    </x-slot>

    <div class="pt-28 pb-20 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-16 text-center max-w-3xl mx-auto" data-aos="fade-up">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Temukan Petualanganmu</h1>
                <p class="text-gray-500 text-lg mb-8">Jelajahi berbagai destinasi eksotis dan paket wisata terbaik yang
                    kami kurasi khusus untuk Anda.</p>

                <form action="{{ route('explore') }}" method="GET" class="relative group">
                    <div class="relative">
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            placeholder="Cari destinasi atau lokasi (contoh: Bali, Malaka...)"
                            class="w-full px-8 py-5 rounded-full border-none shadow-xl focus:ring-2 focus:ring-indigo-500 transition-all text-lg pl-14 bg-white">

                        <div
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-600 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>

                        <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2 bg-indigo-600 text-white px-8 py-3 rounded-full font-bold hover:bg-indigo-700 transition shadow-lg">
                            Cari
                        </button>
                    </div>
                </form>

                @if (request('keyword'))
                    <p class="mt-4 text-sm text-gray-500">
                        Menampilkan hasil untuk: <span
                            class="font-bold text-indigo-600 italic">"{{ request('keyword') }}"</span>
                        <a href="{{ route('explore') }}"
                            class="ml-2 text-red-500 hover:underline font-bold text-xs uppercase tracking-widest leading-none">×
                            Hapus Pencarian</a>
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($items as $item)
                    <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-indigo-100 transition-all duration-500 border border-gray-100 flex flex-col h-full"
                        data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">

                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $item->galleries->count() ? Storage::url($item->galleries->first()->image) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop' }}"
                                alt="{{ $item->title }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                            <div
                                class="absolute top-5 left-5 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-[10px] font-bold text-indigo-700 uppercase tracking-wider shadow-sm">
                                {{ $item->type }}
                            </div>
                        </div>

                        <div class="p-8 flex flex-col flex-grow">
                            <div
                                class="flex items-center text-gray-400 text-xs font-bold uppercase tracking-widest mb-3">
                                <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                </svg>
                                {{ $item->location }}
                            </div>

                            <h4
                                class="text-2xl font-bold text-gray-900 mb-6 group-hover:text-indigo-600 transition-colors duration-300">
                                {{ $item->title }}
                            </h4>

                            <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Harga Mulai
                                    </p>
                                    <p class="text-xl font-black text-indigo-700">
                                        {{ $item->price }}
                                    </p>
                                </div>
                                <a href="{{ route('detail', $item->slug) }}"
                                    class="w-14 h-14 flex items-center justify-center bg-gray-900 text-white rounded-2xl shadow-lg group-hover:bg-orange-500 group-hover:rotate-12 transition-all duration-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full py-24 bg-white rounded-[3rem] text-center border-2 border-dashed border-gray-200">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Destinasi tidak ditemukan</h3>
                        <p class="text-gray-500 mt-2 px-6">Maaf, kami tidak dapat menemukan paket wisata yang cocok
                            dengan kata kunci "{{ request('keyword') }}".</p>
                        <a href="{{ route('explore') }}"
                            class="mt-8 inline-block bg-indigo-50 text-indigo-700 px-8 py-3 rounded-full font-bold hover:bg-indigo-100 transition">
                            Lihat Semua Paket
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
