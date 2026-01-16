<div class="group bg-white rounded-[2rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100"
    data-aos="fade-up" data-aos-delay="{{ $delay ?? 0 }}">

    <div class="relative overflow-hidden h-72">
        <img src="{{ $item->galleries->count() ? Storage::url($item->galleries->first()->image) : 'https://via.placeholder.com/600x400' }}"
            alt="{{ $item->title }}"
            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        <div
            class="absolute top-5 left-5 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-xs font-bold shadow-sm">
            ⭐ 4.9 (2k Reviews)
        </div>
    </div>

    <div class="p-8">
        <div class="flex items-center text-indigo-600 text-xs font-bold uppercase tracking-wider mb-3">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            {{ $item->location }}
        </div>
        <h4 class="text-2xl font-bold mb-4 group-hover:text-indigo-600 transition">{{ $item->title }}</h4>

        <div class="flex justify-between items-center mt-6 pt-6 border-t border-gray-50">
            <div>
                <span class="block text-gray-400 text-xs font-medium">Start From</span>
                <span class="text-xl font-extrabold text-gray-900">IDR {{ number_format($item->price) }}</span>
            </div>
            <a href="{{ route('detail', $item->slug) }}"
                class="w-12 h-12 flex items-center justify-center bg-gray-100 text-gray-900 rounded-full group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</div>
