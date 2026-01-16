<x-app-layout>
    <div class="p-6 md:p-10">
        <header class="mb-8">
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Dashboard Overview</h2>
            <p class="text-gray-500">Selamat datang kembali, berikut ringkasan statistik Malaca Tour hari ini.</p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Paket</p>
                <p class="text-3xl font-black text-gray-900 mt-1">{{ $travel_package }}</p>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sukses</p>
                <p class="text-3xl font-black text-gray-900 mt-1">{{ $transaction_success }}</p>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pending</p>
                <p class="text-3xl font-black text-gray-900 mt-1">{{ $transaction_pending }}</p>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Revenue</p>
                <p class="text-2xl font-black text-indigo-600 mt-1">{{ $revenue }}</p>
            </div>
        </div>

        <div class="bg-indigo-900 rounded-[2.5rem] p-10 text-white shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="text-2xl font-bold">Halo, Administrator!</h3>
                <p class="text-indigo-200 mt-2 max-w-xl">Semua sistem berjalan normal. Kelola paket atau verifikasi
                    transaksi hari ini.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.travel-package.index') }}"
                        class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold transition">
                        Lihat Semua Paket
                    </a>
                </div>
            </div>
            <div class="absolute -right-10 -top-10 w-64 h-64 bg-indigo-800 rounded-full opacity-20"></div>
        </div>
    </div>
</x-app-layout>
