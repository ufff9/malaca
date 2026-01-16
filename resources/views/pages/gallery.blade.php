<x-app-layout>
    <div class="pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Header Halaman --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-2">Moments of Joy</h3>
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">Gallery Wisata Kami</h2>
                <div class="w-24 h-1.5 bg-orange-500 mx-auto mt-4 rounded-full"></div>
                <p class="mt-6 text-gray-500 max-w-2xl mx-auto leading-relaxed">
                    Jelajahi keindahan destinasi kami melalui lensa dokumentasi terbaik. Satu foto mewakili ribuan
                    cerita di setiap paket wisata.
                </p>
            </div>

            {{-- Grid Masonry --}}
            <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
                @forelse ($items as $item)
                    <div class="relative group overflow-hidden rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 border border-white"
                        data-aos="zoom-in">

                        {{-- Link Fancybox untuk Zoom Gambar --}}
                        <a href="{{ Storage::url($item->image) }}" data-fancybox="gallery"
                            data-caption="{{ $item->travel_package?->title }} - {{ $item->travel_package?->location }}">

                            {{-- Image dengan Efek Zoom Saat Hover --}}
                            <img src="{{ Storage::url($item->image) }}"
                                class="w-full h-auto object-cover transform transition duration-1000 group-hover:scale-110 cursor-zoom-in"
                                alt="{{ $item->travel_package?->title }}">
                        </a>

                        {{-- Overlay Gradient (Gunakan pointer-events-none agar tidak menghalangi klik Fancybox) --}}
                        <div
                            class="absolute inset-0 pointer-events-none bg-gradient-to-t from-black/90 via-black/20 to-transparent flex flex-col justify-end p-8 opacity-0 group-hover:opacity-100 transition-opacity duration-500">

                            <span class="text-orange-400 text-xs font-bold uppercase tracking-wider mb-1">
                                {{ $item->travel_package?->location ?? 'Indonesia' }}
                            </span>

                            <h4 class="text-white text-xl font-bold italic mb-4">
                                "{{ $item->travel_package?->title ?? 'Tujuan Wisata' }}"
                            </h4>

                            @if ($item->travel_package)
                                <div class="flex items-center mt-2">
                                    {{-- Gunakan pointer-events-auto agar link Detail tetap bisa diklik --}}
                                    <a href="{{ route('detail', $item->travel_package->slug) }}"
                                        class="pointer-events-auto bg-white/20 backdrop-blur-md text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-white hover:text-indigo-600 transition-all flex items-center gap-2 group/btn">
                                        Lihat Paket
                                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    {{-- State Kosong Tetap Sama --}}
                    <div
                        class="col-span-full text-center py-20 bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-200">
                        <div
                            class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Belum ada foto dokumentasi saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
