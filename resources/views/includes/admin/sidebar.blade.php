<aside class="w-64 bg-white border-r border-gray-100 hidden md:block fixed h-full z-[100] shadow-sm">
    <div class="p-8">
        <h1 class="text-2xl font-black text-indigo-600 tracking-tight">Malaca Admin</h1>
    </div>

    <nav class="mt-4 px-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center px-4 py-4 {{ request()->routeIs('admin.dashboard') ? 'text-white bg-indigo-600 shadow-xl shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }} rounded-2xl transition-all duration-300 group">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="font-bold">Dashboard</span>
        </a>

        <a href="{{ route('admin.travel-package.index') }}"
            class="flex items-center px-4 py-4 {{ request()->routeIs('admin.travel-package.*') ? 'text-white bg-indigo-600 shadow-xl shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }} rounded-2xl transition-all duration-300 group">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.travel-package.*') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
            </svg>
            <span class="font-bold">Paket Wisata</span>
        </a>

        <a href="{{ route('admin.gallery.index') }}"
            class="flex items-center px-4 py-4 {{ request()->routeIs('admin.gallery.*') ? 'text-white bg-indigo-600 shadow-xl shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }} rounded-2xl transition-all duration-300 group">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.gallery.*') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-bold">Galeri Foto</span>
        </a>

        <a href="{{ route('admin.transaction.index') }}"
            class="flex items-center px-4 py-4 {{ request()->routeIs('admin.transaction.*') ? 'text-white bg-indigo-600 shadow-xl shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }} rounded-2xl transition-all duration-300 group">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.transaction.*') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="font-bold">Transaksi</span>
        </a>

        <hr class="my-6 border-gray-100">

        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2">View Website</p>

        <a href="/" target="_blank"
            class="flex items-center px-4 py-3 text-gray-500 hover:bg-orange-50 hover:text-orange-600 rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="font-bold text-sm">Buka Beranda</span>
        </a>

        <a href="{{ url('/explore') }}"
            class="flex items-center px-4 py-3 text-gray-500 hover:bg-orange-50 hover:text-orange-600 rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span class="font-bold text-sm">Cek Katalog Paket</span>
        </a>

        <a href="{{ url('/gallery') }}"
            class="flex items-center px-4 py-3 text-gray-500 hover:bg-orange-50 hover:text-orange-600 rounded-xl transition-all">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-bold text-sm">Lihat Galeri</span>
        </a>
    </nav>

    <div class="absolute bottom-10 w-full px-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center w-full px-4 py-4 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-2xl transition-all font-bold">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>
