<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Malaca Tour & Travel</title>

    {{-- Fonts & CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Fancybox CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            /* Memastikan scrollbar selalu halus */
            scroll-behavior: smooth;
        }

        /* Kostumisasi UI Fancybox agar lebih premium */
        .fancybox__container {
            --fancybox-bg: rgba(15, 15, 15, 0.98);
            --fancybox-accent-color: #4f46e5;
            /* Indigo-600 */
        }

        /* Mencegah pergeseran layout saat sidebar aktif */
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased">

    <div class="min-h-screen flex flex-col">
        @if (request()->is('admin*'))
            <div class="flex flex-1">
                {{-- Sidebar Admin --}}
                @include('includes.admin.sidebar')

                {{-- Main Content Admin --}}
                <main class="flex-1 md:pl-64 min-h-screen transition-all duration-300">
                    <div class="p-8">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        @else
            {{-- Navigation bar untuk User --}}
            @include('layouts.navigation')

            <main class="flex-1 w-full">
                {{ $slot }}
            </main>

            {{-- Opsional: Tambahkan footer di sini jika ada --}}
        @endif
    </div>

    {{-- Scripts Utama --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Inisialisasi AOS (Animasi Scroll)
            AOS.init({
                once: true,
                duration: 800,
                offset: 100,
                easing: 'ease-out-cubic',
            });

            // 2. Inisialisasi Fancybox (Galeri Gambar)
            // Perbaikan: Menghapus karakter '\' yang ada di kode sebelumnya
            Fancybox.bind("[data-fancybox]", {
                Hash: false,
                Thumbs: {
                    autoStart: true,
                },
                Images: {
                    Panzoom: {
                        maxScale: 2,
                    },
                },
                Toolbar: {
                    display: {
                        left: ["infobar"],
                        middle: [],
                        right: ["iterateZoom", "slideshow", "fullscreen", "download", "thumbs", "close"],
                    },
                },
            });
        });
    </script>
</body>

</html>
