<x-app-layout>
    <div class="pt-28 pb-20 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Section --}}
            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-green-500 text-white rounded-2xl font-bold shadow-lg flex items-center animate-bounce">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Breadcrumb --}}
            <nav class="flex mb-8 text-sm font-medium text-gray-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Home</a></li>
                    <li><svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z">
                            </path>
                        </svg></li>
                    <li><a href="{{ route('explore') }}" class="hover:text-indigo-600 transition">Paket Wisata</a></li>
                    <li><svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z">
                            </path>
                        </svg></li>
                    <li class="text-indigo-600 font-bold">{{ $item->title }}</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 space-y-10">

                    {{-- Gallery Section --}}
                    <div class="bg-white p-4 rounded-[2.5rem] shadow-sm border border-gray-100">
                        <div
                            class="relative h-[450px] overflow-hidden rounded-[2rem] mb-4 group shadow-inner bg-gray-100">
                            <img src="{{ $item->galleries->count() ? Storage::url($item->galleries->first()->image) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop' }}"
                                class="w-full h-full object-cover transition duration-700 group-hover:scale-105"
                                id="mainImage" loading="lazy">
                        </div>
                        {{-- Thumbnails --}}
                        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3">
                            @foreach ($item->galleries as $gallery)
                                <button onclick="changeImage('{{ Storage::url($gallery->image) }}', this)"
                                    class="thumbnail-btn h-20 rounded-2xl overflow-hidden border-2 {{ $loop->first ? 'border-indigo-500 shadow-md' : 'border-transparent' }} hover:border-indigo-300 transition-all duration-300">
                                    <img src="{{ Storage::url($gallery->image) }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- About Section --}}
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100 space-y-6">
                        <h2 class="text-3xl font-extrabold text-gray-900">Tentang Destinasi</h2>
                        <div class="prose prose-indigo max-w-none text-gray-600 leading-relaxed text-lg">
                            {!! $item->about !!}
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 pt-8 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Event</p>
                                <p class="font-bold text-gray-900">{{ $item->featured_event }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Language
                                </p>
                                <p class="font-bold text-gray-900">{{ $item->language }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Foods</p>
                                <p class="font-bold text-gray-900">{{ $item->foods }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Duration
                                </p>
                                <p class="font-bold text-gray-900">{{ $item->duration }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Review Section --}}
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-10 pb-8 border-b border-gray-50">
                            <h2 class="text-3xl font-extrabold text-gray-900">Ulasan Wisatawan</h2>
                            <div class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <span
                                        class="text-4xl font-black text-gray-900">{{ number_format($item->reviews->avg('rating') ?? 0, 1) }}</span>
                                    <div class="flex text-orange-400">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-6 h-6 {{ $i <= round($item->reviews->avg('rating') ?? 0) ? 'fill-current' : 'text-gray-200' }}"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <span
                                    class="text-xs text-gray-400 font-bold uppercase tracking-widest">{{ $item->reviews->count() }}
                                    Total Ulasan</span>
                            </div>
                        </div>

                        {{-- Logika Review (Auth) --}}
                        @auth
                            @php
                                $hasPurchased = \App\Models\Transaction::where('users_id', Auth::user()->id)
                                    ->where('travel_packages_id', $item->id)
                                    ->where('transaction_status', 'SUCCESS')
                                    ->exists();
                            @endphp

                            @if ($hasPurchased)
                                <div class="mb-12 p-8 bg-indigo-50/50 rounded-3xl border border-dashed border-indigo-200">
                                    <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z">
                                            </path>
                                            <path fill-rule="evenodd"
                                                d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Tulis Ulasan Anda
                                    </h3>
                                    <form action="{{ route('review.store', $item->id) }}" method="POST">
                                        @csrf
                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                            <div class="md:col-span-1">
                                                <label
                                                    class="block text-xs font-bold text-gray-500 uppercase mb-2">Rating</label>
                                                <select name="rating"
                                                    class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 text-orange-500 font-bold bg-white shadow-sm">
                                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                                    <option value="3">⭐⭐⭐ (3)</option>
                                                    <option value="2">⭐⭐ (2)</option>
                                                    <option value="1">⭐ (1)</option>
                                                </select>
                                            </div>
                                            <div class="md:col-span-3">
                                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Pesan
                                                    Anda</label>
                                                <textarea name="content" rows="2" class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 shadow-sm"
                                                    placeholder="Ceritakan pengalaman liburan Anda..." required></textarea>
                                            </div>
                                        </div>
                                        <button type="submit"
                                            class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Kirim
                                            Review</button>
                                    </form>
                                </div>
                            @endif
                        @endauth

                        {{-- Review List --}}
                        <div class="space-y-8">
                            @forelse($item->reviews as $review)
                                <div class="flex gap-6 pb-8 border-b border-gray-50 last:border-0">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-14 h-14 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-inner">
                                            {{ substr($review->user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-center mb-2">
                                            <h4 class="font-bold text-gray-900 text-lg">{{ $review->user->name }}</h4>
                                            <div class="flex text-orange-400">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-200' }}"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                        </path>
                                                    </svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-gray-600 leading-relaxed italic">"{{ $review->content }}"</p>
                                        <p class="mt-3 text-[10px] text-gray-400 font-bold uppercase">
                                            {{ $review->created_at->translatedFormat('d F Y') }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center py-10 text-gray-400 italic">Belum ada ulasan untuk paket ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Sidebar Booking --}}
                <div class="lg:col-span-1">
                    <div
                        class="bg-white p-8 rounded-[3rem] shadow-2xl shadow-indigo-100/50 border border-gray-100 sticky top-28">
                        <h3 class="text-xl font-extrabold text-gray-900 mb-8 border-b border-gray-50 pb-4">Informasi
                            Booking</h3>

                        <div class="space-y-5 mb-10">
                            <div
                                class="flex justify-between items-center p-5 bg-gray-50 rounded-3xl group hover:bg-indigo-50 transition duration-300">
                                <span class="text-gray-500 font-semibold">Tipe Paket</span>
                                <span
                                    class="font-bold text-indigo-700 uppercase tracking-wide">{{ $item->type }}</span>
                            </div>
                            <div
                                class="flex justify-between items-center p-5 bg-gray-50 rounded-3xl group hover:bg-orange-50 transition duration-300">
                                <span class="text-gray-500 font-semibold">Harga</span>
                                <span class="block text-2xl font-black text-gray-900">
                                    IDR {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        @auth
                            <form action="{{ route('checkout_process', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-6 rounded-[2rem] font-black text-xl shadow-xl shadow-orange-200 transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-wider">
                                    Booking Sekarang
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="block w-full text-center bg-gray-900 hover:bg-black text-white py-6 rounded-[2rem] font-black text-xl transition-all shadow-xl uppercase">
                                Login Untuk Booking
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script Galeri --}}
    <script>
        function changeImage(src, element) {
            // Ganti gambar utama
            document.getElementById('mainImage').src = src;

            // Reset border semua thumbnail
            document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                btn.classList.remove('border-indigo-500', 'shadow-md');
                btn.classList.add('border-transparent');
            });

            // Tambahkan border aktif ke tombol yang diklik
            element.classList.remove('border-transparent');
            element.classList.add('border-indigo-500', 'shadow-md');
        }
    </script>
</x-app-layout>
