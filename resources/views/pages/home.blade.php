<x-app-layout>
    <header class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/bg.jpg') }}" alt="Header Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/20 to-gray-50"></div>
        </div>

        <div class="relative z-10 text-center px-4" data-aos="fade-up" data-aos-duration="1000">
            <span
                class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-white uppercase bg-indigo-600 rounded-full">
                Explore the Paradise
            </span>
            <h2 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight">
                Eksplorasi Dunia <br> Tanpa Batas.
            </h2>
            <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl mx-auto">
                Temukan paket wisata eksklusif Malaca Tour dengan harga yang jujur dan pelayanan premium.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#packages"
                    class="px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white rounded-full font-bold shadow-xl transition transform hover:scale-105">
                    Pilih Paket Wisata
                </a>
                <a href="#"
                    class="px-8 py-4 bg-white/20 backdrop-blur-md text-white rounded-full font-bold border border-white/30 hover:bg-white/30 transition">
                    Lihat Video Tour
                </a>
            </div>
        </div>
    </header>

    <section class="relative z-20 -mt-16 max-w-5xl mx-auto px-6">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-8 md:p-12 grid grid-cols-2 md:grid-cols-4 gap-8 text-center"
            data-aos="zoom-in">
            <div>
                <h4 class="text-3xl font-extrabold text-indigo-600">12K+</h4>
                <p class="text-sm text-gray-500 font-medium">Happy Travelers</p>
            </div>
            <div>
                <h4 class="text-3xl font-extrabold text-indigo-600">50+</h4>
                <p class="text-sm text-gray-500 font-medium">Destinations</p>
            </div>
            <div>
                <h4 class="text-3xl font-extrabold text-indigo-600">4.9</h4>
                <p class="text-sm text-gray-500 font-medium">Average Rating</p>
            </div>
            <div>
                <h4 class="text-3xl font-extrabold text-indigo-600">10+</h4>
                <p class="text-sm text-gray-500 font-medium">Years Experience</p>
            </div>
        </div>
    </section>

    <main id="packages" class="max-w-7xl mx-auto py-24 px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
            <div data-aos="fade-right">
                <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-2">Popular Destinations</h3>
                <h2 class="text-4xl font-extrabold text-gray-900">Paket Wisata Favorit</h2>
            </div>
            <p class="text-gray-500 max-w-sm" data-aos="fade-left">
                Pilihan destinasi terbaik yang telah dikurasi khusus untuk pengalaman liburan tak terlupakan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @forelse($items as $item)
                <div class="group bg-white rounded-[2rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100"
                    data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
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
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $item->location }}
                        </div>
                        <h4 class="text-2xl font-bold mb-4 group-hover:text-indigo-600 transition">{{ $item->title }}
                        </h4>

                        <div class="flex justify-between items-center mt-6 pt-6 border-t border-gray-50">
                            <div>
                                <span class="block text-gray-400 text-xs font-medium">Start From</span>
                                <span class="text-xl font-extrabold text-gray-900">{{ $item->price }}</span>
                            </div>
                            <a href="{{ route('detail', $item->slug) }}"
                                class="w-12 h-12 flex items-center justify-center bg-gray-100 text-gray-900 rounded-full group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-3 text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-gray-200">
                    <p class="text-gray-500 font-medium">Belum ada paket wisata tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </main>

    <section class="bg-indigo-900 py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-orange-400 font-bold uppercase tracking-widest text-sm mb-2">Testimonials</h3>
                <h2 class="text-4xl font-extrabold text-white">Apa Kata Mereka?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white/10 backdrop-blur-md p-8 rounded-[2rem] border border-white/10 flex flex-col justify-between"
                    data-aos="fade-up" data-aos-delay="100">
                    <p class="text-gray-300 italic mb-6">"Pengalaman luar biasa! Malaca Tour memberikan pelayanan yang
                        sangat profesional dan hotel yang dipilih sangat mewah."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/150?u=1"
                            class="w-12 h-12 rounded-full border-2 border-orange-500">
                        <div>
                            <h5 class="text-white font-bold">Rizky Ramadhan</h5>
                            <p class="text-gray-400 text-xs">Solo Traveler</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-8 rounded-[2rem] border border-white/10 flex flex-col justify-between"
                    data-aos="fade-up" data-aos-delay="200">
                    <p class="text-gray-300 italic mb-6">"Proses booking sangat mudah dan transparan. Tidak ada biaya
                        tersembunyi, sesuai dengan jargon mereka 'Harga Jujur'."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/150?u=2"
                            class="w-12 h-12 rounded-full border-2 border-orange-500">
                        <div>
                            <h5 class="text-white font-bold">Siti Aisyah</h5>
                            <p class="text-gray-400 text-xs">Family Trip</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-8 rounded-[2rem] border border-white/10 flex flex-col justify-between"
                    data-aos="fade-up" data-aos-delay="300">
                    <p class="text-gray-300 italic mb-6">"Tour guide sangat ramah dan menguasai medan. Foto-foto
                        liburan
                        saya jadi sangat bagus berkat bantuan mereka!"</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/150?u=3"
                            class="w-12 h-12 rounded-full border-2 border-orange-500">
                        <div>
                            <h5 class="text-white font-bold">Budi Santoso</h5>
                            <p class="text-gray-400 text-xs">Photographer</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-white pt-24 pb-12 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <h1 class="text-2xl font-extrabold tracking-tighter text-indigo-700 mb-6">
                    MALACA<span class="text-orange-500">TOUR.</span>
                </h1>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Mewujudkan liburan impian Anda dengan pelayanan premium dan harga terbaik sejak tahun 2015.
                </p>
            </div>
            <div>
                <h5 class="font-bold text-gray-900 mb-6">Quick Links</h5>
                <ul class="space-y-4 text-sm text-gray-500">
                    <li><a href="#" class="hover:text-indigo-600 transition">Paket Tour</a></li>
                    <li><a href="#" class="hover:text-indigo-600 transition">Gallery</a></li>
                    <li><a href="#" class="hover:text-indigo-600 transition">Testimonials</a></li>
                </ul>
            </div>
            <div>
                <h5 class="font-bold text-gray-900 mb-6">Contact Info</h5>
                <ul class="space-y-4 text-sm text-gray-500">
                    <li class="flex items-center gap-3">
                        <span>📍 Jakarta, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span>📞 +62 812 3456 789</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span>✉️ hello@malacatour.com</span>
                    </li>
                </ul>
            </div>
            <div>
                <h5 class="font-bold text-gray-900 mb-6">Newsletter</h5>
                <p class="text-sm text-gray-500 mb-4">Dapatkan info promo menarik setiap minggu.</p>
                <div class="flex">
                    <input type="email" placeholder="Email Anda"
                        class="bg-gray-100 border-none rounded-l-xl px-4 py-3 text-sm focus:ring-indigo-600 w-full">
                    <button class="bg-indigo-600 text-white px-4 py-3 rounded-r-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="2" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 pt-12 border-t border-gray-50 text-center">
            <p class="text-gray-400 text-xs font-medium">© 2026 Malaca Tour & Travel. All rights reserved.</p>
        </div>
    </footer>
</x-app-layout>
