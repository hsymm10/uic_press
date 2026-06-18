<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>UIC Press | Penerbitan & Percetakan Instansi</title>
        
        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .serif-title {
                font-family: 'Playfair Display', serif;
            }
            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }
            ::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
            ::-webkit-scrollbar-thumb {
                background: #c1c1c1;
                border-radius: 4px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #a8a8a8;
            }
            /* 3D Book Spine Effect */
            .book-cover {
                position: relative;
                transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;
                transform-style: preserve-3d;
                cursor: pointer;
            }
            .book-cover::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 10px;
                height: 100%;
                background: linear-gradient(to right, rgba(0,0,0,0.15) 0%, rgba(255,255,255,0.1) 50%, rgba(0,0,0,0.25) 100%);
                border-top-left-radius: 2px;
                border-bottom-left-radius: 2px;
            }
            .book-card:hover .book-cover {
                transform: translateY(-8px) rotateY(-5deg);
                box-shadow: 12px 16px 28px rgba(0,0,0,0.15), 4px 6px 10px rgba(0,0,0,0.1);
            }
            
            /* Preloader Styles */
            #preloader {
                position: fixed;
                inset: 0;
                background-color: #ffffff;
                z-index: 99999;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                transition: opacity 0.6s cubic-bezier(0.25, 1, 0.5, 1), visibility 0.6s cubic-bezier(0.25, 1, 0.5, 1);
            }
            #preloader.fade-out {
                opacity: 0;
                visibility: hidden;
            }
            .pulsate-logo {
                animation: pulse-logo 1.5s infinite ease-in-out;
            }
            @keyframes pulse-logo {
                0%, 100% { transform: scale(1); opacity: 1; filter: drop-shadow(0 0 0px rgba(16, 185, 129, 0)); }
                50% { transform: scale(1.08); opacity: 0.85; filter: drop-shadow(0 10px 15px rgba(16, 185, 129, 0.3)); }
            }
            .loading-line {
                width: 140px;
                height: 4px;
                background-color: #e5e7eb;
                border-radius: 2px;
                overflow: hidden;
                margin-top: 24px;
            }
            .loading-progress {
                width: 50%;
                height: 100%;
                background-color: #059669;
                border-radius: 2px;
                animation: progress-slide 1.5s infinite ease-in-out;
            }
            @keyframes progress-slide {
                0% { transform: translateX(-100%); }
                100% { transform: translateX(200%); }
            }

            /* Scroll Reveal Animations */
            .reveal-section {
                opacity: 0;
                transform: translateY(35px);
                transition: opacity 0.8s cubic-bezier(0.25, 1, 0.5, 1), transform 0.8s cubic-bezier(0.25, 1, 0.5, 1);
            }
            .reveal-section.reveal-active {
                opacity: 1;
                transform: translateY(0);
            }

            /* Carousel Custom styles */
            #hero-carousel {
                will-change: transform;
            }

            /* High quality print styling for the invoice (Gambar 1 Style) */
            @media print {
                body {
                    background-color: #ffffff !important;
                    color: #000000 !important;
                }
                /* Hide everything except the print area */
                body > * {
                    display: none !important;
                }
                #invoice-print-area, #invoice-print-area * {
                    visibility: visible !important;
                    display: block !important;
                }
                /* Print Area wrapper setup */
                #invoice-print-area {
                    display: block !important;
                    position: absolute !important;
                    left: 0 !important;
                    top: 0 !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    background: #ffffff !important;
                    color: #000000 !important;
                    border: none !important;
                    box-shadow: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }
                /* Overwrite text colors to standard dark print */
                #invoice-print-area * {
                    color: #000000 !important;
                }
                #invoice-print-area span, #invoice-print-area h4, #invoice-print-area h5, #invoice-print-area div, #invoice-print-area p {
                    color: #000000 !important;
                }
                #invoice-print-area .text-gray-400, #invoice-print-area .text-gray-500 {
                    color: #4b5563 !important;
                }
                /* Make specs look like a clean table/list */
                #invoice-print-area .bg-gray-900\/60 {
                    background-color: #f3f4f6 !important;
                    border: 1px solid #d1d5db !important;
                    color: #000000 !important;
                }
                /* Highlight total cost & category with professional dark grey */
                #invoice-print-area #inv-buku-kategori, #invoice-print-area #inv-total-tagihan {
                    color: #047857 !important;
                    font-weight: 800 !important;
                }
                #invoice-print-area #lunas-stamp {
                    display: flex !important;
                    visibility: visible !important;
                    opacity: 1 !important;
                    color: #059669 !important;
                    border: 4px solid #059669 !important;
                    border-radius: 9999px !important;
                    background: none !important;
                }
            }
        </style>

    </head>
    <body class="bg-[#FCFDFD] text-gray-800 min-h-screen flex flex-col antialiased">
        <!-- PRELOADER LOADING UIC PRESS -->
        <div id="preloader">
            <script>
                if (sessionStorage.getItem('preloader_shown')) {
                    document.getElementById('preloader').style.display = 'none';
                }
            </script>
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-2xl bg-emerald-600 flex items-center justify-center text-white font-extrabold text-3xl shadow-lg shadow-emerald-600/30 pulsate-logo">
                    U
                </div>
                <h2 class="text-xl font-bold tracking-tight text-gray-900 mt-4">UIC PRESS</h2>
                <p class="text-xs text-gray-400 tracking-widest uppercase mt-1">Penerbitan & Percetakan</p>
                <div class="loading-line">
                    <div class="loading-progress"></div>
                </div>
            </div>
        </div>

        <!-- ONBOARDING PROMO POP-UP (Gambar diskon cetak buku) -->
        <div id="promo-popup" class="fixed inset-0 z-[9999] bg-gray-950/65 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-500 opacity-0 pointer-events-none">
            <div class="bg-white rounded-3xl overflow-hidden shadow-2xl max-w-lg w-full relative transform scale-90 transition-transform duration-500 border border-gray-100" id="promo-card">
                <!-- Close Button -->
                <button type="button" onclick="closePromoPopup()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/20 hover:bg-white/40 text-white hover:text-gray-900 flex items-center justify-center transition-all z-20 backdrop-blur-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Banner Image / Header -->
                <div class="bg-gradient-to-br from-emerald-600 to-teal-800 p-8 text-white relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full bg-white/5 border border-white/10"></div>
                    <div class="absolute -left-10 -top-10 w-32 h-32 rounded-full bg-white/5 border border-white/10"></div>
                    
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-emerald-500 text-white mb-4">
                        Katalog Khusus
                    </span>
                    <h3 class="serif-title text-3xl font-extrabold leading-tight">Diskon Spesial Cetak Buku!</h3>
                    <p class="text-sm text-emerald-100 mt-2">Dapatkan potongan harga hingga 20% untuk cetak naskah akademis pertama Anda.</p>
                </div>

                <!-- Body Content -->
                <div class="p-8 space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Gratis Pengajuan ISBN & E-ISBN</h4>
                            <p class="text-xs text-gray-500 mt-1">Khusus bagi instansi pemerintahan dan universitas mitra UIC Press, pengajuan ISBN dan katalog perpustakaan gratis.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Formulir Keaslian Karya Instan</h4>
                            <p class="text-xs text-gray-500 mt-1">Kami bantu sediakan template berkas keaslian bermaterai secara digital untuk kelancaran pendaftaran buku.</p>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="grid grid-cols-2 gap-4 pt-4">
                        <button type="button" onclick="closePromoPopup()" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-all text-center">
                            Nanti Saja
                        </button>
                        <a href="#layanan" onclick="closePromoPopup()" class="py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all text-center shadow-lg shadow-emerald-600/20">
                            Klaim Promo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php $baseUrl = str_replace('/index.php', '', url('/')); @endphp
        <!-- HEADER / NAVIGATION -->
        <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Brand Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-emerald-600/20">
                            U
                        </div>
                        <div>
                            <span class="text-xl font-bold tracking-tight text-gray-950">Logo</span>
                            <span class="text-xl font-light text-gray-400 mx-1.5">|</span>
                            <span class="text-base font-semibold tracking-wide text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">Instansi</span>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="{{ $baseUrl }}" class="text-[15px] font-bold text-emerald-600 transition-colors duration-200 relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Beranda</a>
                        <a href="{{ $baseUrl }}/index.php/tentang-kami" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Tentang Kami</a>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Layanan</a>
                        <a href="{{ $baseUrl }}/index.php/panduan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Panduan</a>
                        <a href="{{ $baseUrl }}/index.php/pantau-progres" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Pantau Progres</a>
                        <a href="{{ $baseUrl }}/index.php/kontak" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Kontak Kami</a>
                    </nav>


                    <!-- Search Input & Auth (Gambar 5 Style) -->
                    <div class="flex items-center gap-4">
                        <div class="relative hidden sm:flex items-center bg-gray-50 border border-gray-200 rounded-full pl-4 pr-1.5 py-1.5 shadow-sm hover:border-gray-300 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/10 transition-all duration-300 w-80 cursor-pointer" onclick="window.location.href='{{ $baseUrl }}/index.php/cari-buku'">
                            <input type="text" placeholder="Search..." readonly class="bg-transparent text-sm text-gray-700 outline-none w-28 placeholder-gray-400 cursor-pointer">
                            <div class="w-[1px] h-4 bg-gray-200 mx-2"></div>
                            <div class="flex items-center gap-1 text-xs text-gray-500 font-semibold cursor-pointer select-none">
                                <span>All Categories</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </div>
                            <div class="w-[1px] h-4 bg-gray-200 mx-2"></div>
                            <!-- Voice Recording Microphone Icon -->
                            <button type="button" class="text-gray-400 hover:text-emerald-600 transition-colors p-1" onclick="event.stopPropagation(); window.location.href='{{ $baseUrl }}/index.php/cari-buku?voice=true'">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                                </svg>
                            </button>
                            <!-- Search Icon Button -->
                            <button type="button" class="ml-2 w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center hover:bg-emerald-700 transition-colors shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                                </svg>
                            </button>
                        </div>
                        <button onclick="toggleMobileMenu()" class="md:hidden text-gray-600 hover:text-emerald-600 transition-colors p-1.5 hover:bg-gray-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- MOBILE SLIDING NAVIGATION -->
        <div id="mobile-menu" class="fixed inset-y-0 right-0 z-[100] w-full max-w-xs bg-white shadow-2xl border-l border-gray-100 flex flex-col justify-between p-6 transform translate-x-full transition-transform duration-300">
            <div>
                <div class="flex items-center justify-between pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-extrabold text-sm">
                            U
                        </div>
                        <span class="font-bold text-gray-950">UIC Press</span>
                    </div>
                    <button type="button" onclick="toggleMobileMenu()" class="text-gray-400 hover:text-gray-900 transition-colors p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Search Bar -->
                <div class="my-6">
                    <div class="flex items-center bg-gray-50 border border-gray-200 rounded-full pl-4 pr-1 py-1 cursor-pointer" onclick="window.location.href='{{ $baseUrl }}/index.php/cari-buku'">
                        <input type="text" placeholder="Cari buku..." readonly class="bg-transparent text-sm text-gray-700 outline-none w-full placeholder-gray-400 cursor-pointer">
                        <button class="p-2 text-gray-400 hover:text-emerald-600 transition-colors" onclick="event.stopPropagation(); window.location.href='{{ $baseUrl }}/index.php/cari-buku?voice=true'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <nav class="flex flex-col gap-4">
                    <a href="{{ $baseUrl }}" class="text-base font-bold text-emerald-600 transition-colors">Beranda</a>
                    <a href="{{ $baseUrl }}/index.php/tentang-kami" class="text-base font-medium text-gray-700 hover:text-emerald-600 transition-colors">Tentang Kami</a>
                    <a href="{{ $baseUrl }}/index.php/layanan" class="text-base font-medium text-gray-700 hover:text-emerald-600 transition-colors">Layanan</a>
                    <a href="{{ $baseUrl }}/index.php/panduan" class="text-base font-medium text-gray-700 hover:text-emerald-600 transition-colors">Panduan</a>
                    <a href="{{ $baseUrl }}/index.php/pantau-progres" class="text-base font-medium text-gray-700 hover:text-emerald-600 transition-colors">Pantau Progres</a>
                    <a href="{{ $baseUrl }}/index.php/kontak" onclick="toggleMobileMenu()" class="text-base font-medium text-gray-700 hover:text-emerald-600 transition-colors">Kontak Kami</a>
                </nav>

            </div>
            
            <div class="pt-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">&copy; 2026 UIC Press. All rights reserved.</p>
            </div>
        </div>
        <!-- Mobile Menu Backdrop -->
        <div id="mobile-backdrop" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300" onclick="toggleMobileMenu()"></div>

        <!-- HERO BANNER -->
        <section class="relative overflow-hidden py-16 bg-gradient-to-br from-emerald-50 via-white to-gray-50 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span>
                            Portal Penerbitan Buku Instansi
                        </span>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-950 tracking-tight leading-tight">
                            Mewujudkan Ide Anda Menjadi <span class="text-emerald-600 underline decoration-wavy decoration-emerald-200">Karya Cetak</span> Bernilai Tinggi
                        </h1>
                        <p class="text-lg text-gray-600 max-w-xl mx-auto lg:mx-0">
                            Layanan penerbitan buku profesional, pengajuan ISBN, desain layout, percetakan berkualitas tinggi, hingga distribusi luas untuk akademisi, peneliti, dan penulis instansi.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="#penerbitan-wizard" class="inline-flex items-center justify-center px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/30 hover:translate-y-[-2px]">
                                Mulai Menerbitkan
                            </a>
                            <a href="#katalog" class="inline-flex items-center justify-center px-6 py-3.5 bg-white border border-gray-200 hover:border-gray-300 text-gray-700 font-semibold rounded-xl transition-all hover:bg-gray-50">
                                Jelajahi Buku
                            </a>
                        </div>
                        <div class="grid grid-cols-3 gap-6 pt-6 border-t border-gray-200/60 max-w-md mx-auto lg:mx-0">
                            <div>
                                <span class="block text-2xl font-bold text-gray-950">1,200+</span>
                                <span class="text-xs text-gray-500">Buku Terbit</span>
                            </div>
                            <div>
                                <span class="block text-2xl font-bold text-gray-950">98%</span>
                                <span class="text-xs text-gray-500">Puas Layanan</span>
                            </div>
                            <div>
                                <span class="block text-2xl font-bold text-gray-950">50+</span>
                                <span class="text-xs text-gray-500">Mitra Instansi</span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-5 relative hidden lg:block">
                        <div class="relative w-full aspect-square max-w-md mx-auto">
                            <!-- Background shapes -->
                            <div class="absolute inset-0 bg-emerald-200 rounded-3xl rotate-6 opacity-30 blur-2xl"></div>
                            <div class="absolute inset-6 bg-emerald-600 rounded-3xl -rotate-6 opacity-20"></div>
                            <!-- Mockup Books container -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="relative w-64 h-80 bg-gradient-to-br from-emerald-600 to-teal-800 rounded-r-2xl shadow-2xl flex flex-col justify-between p-6 text-white transform -rotate-12 hover:-rotate-3 transition-transform duration-500">
                                    <div class="border-b border-white/20 pb-4">
                                        <p class="text-xs tracking-wider uppercase opacity-80">Jurnal Akademik</p>
                                        <h3 class="serif-title text-xl font-bold mt-2">Metodologi Riset Modern</h3>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold opacity-70">Tim Peneliti UIC</p>
                                        <div class="mt-4 flex items-center justify-between">
                                            <span class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-xs">UIC</span>
                                            <span class="text-[10px] bg-white/30 px-2 py-0.5 rounded-full font-bold">2026</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ═══ PROMO COUNTDOWN BANNER ═══ -->
        <div class="bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-500 text-white py-3 px-4">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-center gap-3 text-center">
                <div class="flex items-center gap-2 text-sm font-bold">
                    <span class="inline-flex items-center gap-1 bg-yellow-400 text-yellow-900 px-2 py-0.5 rounded-full text-xs font-extrabold animate-pulse">🎁 PROMO</span>
                    <span>Diskon 15% untuk pendaftaran paket Premium sebelum:</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex gap-1.5 items-center">
                        <div class="bg-white/20 backdrop-blur rounded-lg px-2.5 py-1 text-center min-w-[42px]">
                            <span id="cd-days" class="block text-lg font-extrabold leading-none">00</span>
                            <span class="text-[8px] uppercase tracking-wider opacity-80">Hari</span>
                        </div>
                        <span class="font-bold opacity-60">:</span>
                        <div class="bg-white/20 backdrop-blur rounded-lg px-2.5 py-1 text-center min-w-[42px]">
                            <span id="cd-hours" class="block text-lg font-extrabold leading-none">00</span>
                            <span class="text-[8px] uppercase tracking-wider opacity-80">Jam</span>
                        </div>
                        <span class="font-bold opacity-60">:</span>
                        <div class="bg-white/20 backdrop-blur rounded-lg px-2.5 py-1 text-center min-w-[42px]">
                            <span id="cd-mins" class="block text-lg font-extrabold leading-none">00</span>
                            <span class="text-[8px] uppercase tracking-wider opacity-80">Menit</span>
                        </div>
                        <span class="font-bold opacity-60">:</span>
                        <div class="bg-white/20 backdrop-blur rounded-lg px-2.5 py-1 text-center min-w-[42px]">
                            <span id="cd-secs" class="block text-lg font-extrabold leading-none">00</span>
                            <span class="text-[8px] uppercase tracking-wider opacity-80">Detik</span>
                        </div>
                    </div>
                    <a href="#penerbitan-wizard" class="ml-2 bg-white text-emerald-700 font-extrabold text-xs px-4 py-1.5 rounded-lg hover:bg-emerald-50 transition-all whitespace-nowrap">Daftar Sekarang →</a>
                </div>
            </div>
        </div>
        <script>
        (function() {
            // Target: last day of current month
            const now = new Date();
            const target = new Date(now.getFullYear(), now.getMonth() + 1, 0, 23, 59, 59);

            function updateCD() {
                const diff = Math.max(0, target - new Date());
                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                const pad = n => String(n).padStart(2,'0');
                document.getElementById('cd-days').textContent  = pad(d);
                document.getElementById('cd-hours').textContent = pad(h);
                document.getElementById('cd-mins').textContent  = pad(m);
                document.getElementById('cd-secs').textContent  = pad(s);
            }
            updateCD();
            setInterval(updateCD, 1000);
        })();
        </script>


        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-24">
            
            <!-- SECTION: PORTFOLIO CAROUSEL (Gambar 2) -->
            <section class="reveal-section relative">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Galeri & Fasilitas UIC Press</h2>
                    <div class="w-12 h-1 bg-emerald-600 mx-auto mt-3 rounded-full"></div>
                </div>

                <div class="relative overflow-hidden rounded-3xl shadow-xl aspect-[21/9] bg-gray-950 group/carousel">
                    <!-- Carousel Slides -->
                    <div id="hero-carousel" class="flex transition-transform duration-700 ease-out h-full w-full">
                        <!-- Slide 1 -->
                        <div class="w-full flex-shrink-0 h-full relative">
                            <img src="{{ $baseUrl }}/images/book_printing.png" class="w-full h-full object-cover opacity-85" alt="Fasilitas Percetakan Modern">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-950/80 via-transparent to-transparent flex flex-col justify-end p-6 sm:p-12 text-white">
                                <span class="text-xs sm:text-sm font-semibold text-emerald-400 uppercase tracking-widest mb-2">Fasilitas & Mesin</span>
                                <h3 class="text-xl sm:text-3xl font-extrabold">Mesin Cetak Digital Presisi Tinggi</h3>
                                <p class="text-sm text-gray-300 mt-2 max-w-xl hidden sm:block">Kami mengoperasikan unit produksi digital termutakhir untuk hasil cetak buku instansi yang tajam dan tahan lama.</p>
                            </div>
                        </div>
                        <!-- Slide 2 -->
                        <div class="w-full flex-shrink-0 h-full relative">
                            <img src="{{ $baseUrl }}/images/campus_facade.png" class="w-full h-full object-cover opacity-85" alt="Gedung Kampus Universitas">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-950/80 via-transparent to-transparent flex flex-col justify-end p-6 sm:p-12 text-white">
                                <span class="text-xs sm:text-sm font-semibold text-emerald-400 uppercase tracking-widest mb-2">Kampus Utama</span>
                                <h3 class="text-xl sm:text-3xl font-extrabold">Universitas Ibnu Chaldun Jakarta</h3>
                                <p class="text-sm text-gray-300 mt-2 max-w-xl hidden sm:block">Pusat akademisi dan pengembangan riset ilmiah unggulan nasional.</p>
                            </div>
                        </div>
                        <!-- Slide 3 -->
                        <div class="w-full flex-shrink-0 h-full relative">
                            <img src="{{ $baseUrl }}/images/campus_library.png" class="w-full h-full object-cover opacity-85" alt="Perpustakaan Pusat">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-950/80 via-transparent to-transparent flex flex-col justify-end p-6 sm:p-12 text-white">
                                <span class="text-xs sm:text-sm font-semibold text-emerald-400 uppercase tracking-widest mb-2">Pustaka Utama</span>
                                <h3 class="text-xl sm:text-3xl font-extrabold">Ruang Baca & Referensi Lengkap</h3>
                                <p class="text-sm text-gray-300 mt-2 max-w-xl hidden sm:block">Perpustakaan nyaman dengan ribuan koleksi buku fisik dan digital siap mendukung riset Anda.</p>
                            </div>
                        </div>
                        <!-- Slide 4 -->
                        <div class="w-full flex-shrink-0 h-full relative">
                            <img src="{{ $baseUrl }}/images/student_study_space.png" class="w-full h-full object-cover opacity-85" alt="Area Diskusi Mahasiswa">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-950/80 via-transparent to-transparent flex flex-col justify-end p-6 sm:p-12 text-white">
                                <span class="text-xs sm:text-sm font-semibold text-emerald-400 uppercase tracking-widest mb-2">Ruang Kolaborasi</span>
                                <h3 class="text-xl sm:text-3xl font-extrabold">Diskusi Kreatif & Editor Review</h3>
                                <p class="text-sm text-gray-300 mt-2 max-w-xl hidden sm:block">Kolaborasi erat tim editor bersama penulis untuk penyempurnaan naskah.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Arrows -->
                    <button id="carousel-prev" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-black/30 hover:bg-black/60 backdrop-blur-sm text-white flex items-center justify-center transition-all opacity-0 group-hover/carousel:opacity-100 focus:opacity-100 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <button id="carousel-next" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-black/30 hover:bg-black/60 backdrop-blur-sm text-white flex items-center justify-center transition-all opacity-0 group-hover/carousel:opacity-100 focus:opacity-100 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>

                    <!-- Indicators -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                        <button class="carousel-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white transition-all duration-300" data-slide="0"></button>
                        <button class="carousel-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white transition-all duration-300" data-slide="1"></button>
                        <button class="carousel-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white transition-all duration-300" data-slide="2"></button>
                        <button class="carousel-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white transition-all duration-300" data-slide="3"></button>
                    </div>
                </div>
            </section>

            <!-- SECTION 1: KAMI MELAYANI -->
            <section id="layanan" class="scroll-mt-24 reveal-section">
                <div class="text-center max-w-xl mx-auto mb-12">
                    <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Kami Melayani</h2>
                    <div class="w-12 h-1 bg-emerald-600 mx-auto mt-3 rounded-full"></div>
                    <p class="text-gray-500 mt-4">Solusi terlengkap untuk mendukung publikasi, percetakan, dan penerbitan karya ilmiah Anda.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <!-- Service 1 -->
                    <div class="bg-white border border-emerald-500/20 hover:border-emerald-500 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-950 text-lg">Penerbitan Buku</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">Proses penerbitan naskah akademis, fiksi, maupun umum dengan standar mutu tinggi.</p>
                        </div>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 mt-6 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Selengkapnya
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <!-- Service 2 -->
                    <div class="bg-white border border-emerald-500/20 hover:border-emerald-500 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 2.24a4.502 4.502 0 00-2.235 2.235m5.15 5.15a4.5 4.5 0 01-5.15-5.15" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-950 text-lg">Pengajuan ISBN</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">Pengurusan registrasi identitas buku ISBN dan E-ISBN resmi ke Perpustakaan Nasional.</p>
                        </div>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 mt-6 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Selengkapnya
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <!-- Service 3 -->
                    <div class="bg-white border border-emerald-500/20 hover:border-emerald-500 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-3.078 0L3.72 17.65a3 3 0 00-1.47 2.59v1.01a.75.75 0 00.75.75h18a.75.75 0 00.75-.75v-1.01a3 3 0 00-1.47-2.59l-2.732-1.528a3 3 0 00-3.078 0L12 17.25l-2.47-1.128z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-950 text-lg">Editing & Layout</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">Jasa penataan letak isi buku, proofreading tata bahasa, serta desain tata letak estetis.</p>
                        </div>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 mt-6 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Selengkapnya
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <!-- Service 4 -->
                    <div class="bg-white border border-emerald-500/20 hover:border-emerald-500 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-950 text-lg">Desain Cover</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">Tim kreatif berpengalaman mendesain sampul luar buku yang menarik dan memikat pembaca.</p>
                        </div>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 mt-6 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Selengkapnya
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <!-- Service 5 -->
                    <div class="bg-white border border-emerald-500/20 hover:border-emerald-500 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-950 text-lg">Distribusi Pasar</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">Mendistribusikan karya cetak Anda ke pasar buku fisik nasional maupun toko daring.</p>
                        </div>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 mt-6 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Selengkapnya
                            <span>&rarr;</span>
                        </a>
                    </div>
            </section>

            <!-- SECTION 1B: INTERACTIVE PUBLISHING WIZARD (PORTAL PENERBITAN MANDIRI) (Gambar 2 Style) -->
            <section id="penerbitan-wizard" class="scroll-mt-24 py-16 bg-gradient-to-b from-gray-50 via-white to-gray-50 border-y border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 mb-3 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Portal Mandiri
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-950 tracking-tight">Mulai Menerbitkan Buku</h2>
                        <div class="w-12 h-1 bg-emerald-600 mx-auto mt-3 rounded-full"></div>
                        <p class="text-gray-500 mt-3 max-w-xl mx-auto text-xs sm:text-sm leading-relaxed">
                            Lengkapi profil Anda, tentukan spesifikasi buku secara mandiri, hitung estimasi biaya instan, dan dapatkan invoice cetak resmi dalam hitungan detik.
                        </p>
                               <!-- Horizontal Progress Stepper - 4 Steps -->
                    <div class="max-w-xl mx-auto mb-10 bg-white border border-gray-100 shadow-md shadow-gray-200/20 rounded-2xl p-5 relative">
                        <div class="relative flex items-center justify-between">
                            <!-- Background line -->
                            <div class="absolute left-5 right-5 top-5 h-0.5 bg-gray-150 z-0"></div>
                            <!-- Active progress line container -->
                            <div class="absolute left-5 right-5 top-5 h-0.5 z-0">
                                <div id="wizard-progress-bar" class="h-full bg-emerald-600 rounded-full transition-all duration-500" style="width: 0%;"></div>
                            </div>

                            <!-- Step 1 -->
                            <div class="relative z-10 flex flex-col items-center">
                                <div id="step-indicator-1" class="w-10 h-10 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center shadow-lg shadow-emerald-600/20 border-4 border-white transition-all duration-300">1</div>
                                <span class="text-[10px] font-bold mt-2 text-emerald-700 text-center">Profil &amp; Naskah</span>
                            </div>

                            <!-- Step 2 -->
                            <div class="relative z-10 flex flex-col items-center">
                                <div id="step-indicator-2" class="w-10 h-10 rounded-full bg-white text-gray-400 font-bold flex items-center justify-center shadow-sm border-4 border-white transition-all duration-300">2</div>
                                <span class="text-[10px] font-semibold mt-2 text-gray-400 text-center">Spesifikasi Cetak</span>
                            </div>

                            <!-- Step 3 -->
                            <div class="relative z-10 flex flex-col items-center">
                                <div id="step-indicator-3" class="w-10 h-10 rounded-full bg-white text-gray-400 font-bold flex items-center justify-center shadow-sm border-4 border-white transition-all duration-300">3</div>
                                <span class="text-[10px] font-semibold mt-2 text-gray-400 text-center">Invoice &amp; Bayar</span>
                            </div>

                            <!-- Step 4 -->
                            <div class="relative z-10 flex flex-col items-center">
                                <div id="step-indicator-4" class="w-10 h-10 rounded-full bg-white text-gray-400 font-bold flex items-center justify-center shadow-sm border-4 border-white transition-all duration-300">✓</div>
                                <span class="text-[10px] font-semibold mt-2 text-gray-400 text-center">Konfirmasi</span>
                            </div>
                        </div>
                        <!-- Step label below bar -->
                        <p id="wizard-step-label" class="text-center text-xs text-gray-500 mt-4 font-semibold">Langkah 1 dari 4 — Profil &amp; Naskah</p>
                    </div>           </div>

                    <!-- Split Grid Layout for Compact & Professional Design -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        
                        <!-- LEFT COLUMN: Sticky Live Cost Summary Card -->
                        <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-6">
                            
                            <!-- Live Calculator Summary Card (Real-Time Visual Feedback) -->
                            <div class="bg-emerald-950 text-white rounded-2xl p-5 shadow-xl relative overflow-hidden border border-emerald-900">
                                <div class="absolute -right-10 -bottom-10 w-28 h-28 bg-emerald-800/10 rounded-full blur-xl pointer-events-none"></div>
                                <h4 class="text-[10px] font-black uppercase tracking-wider text-emerald-400 mb-3.5">Ringkasan Biaya Instan</h4>
                                <div class="space-y-2.5 text-[11px] mb-4">
                                    <div class="flex justify-between border-b border-emerald-900/40 pb-1.5">
                                        <span class="text-emerald-300">Kategori:</span>
                                        <span id="live-cat" class="font-bold text-white">Buku Non-Fiksi</span>
                                    </div>
                                    <div class="flex justify-between border-b border-emerald-900/40 pb-1.5">
                                        <span class="text-emerald-300">Paket:</span>
                                        <span id="live-paket" class="font-bold text-white">E-Book</span>
                                    </div>
                                    <div class="flex justify-between border-b border-emerald-900/40 pb-1.5">
                                        <span class="text-emerald-300">Registrasi ISBN:</span>
                                        <span class="font-bold text-emerald-400">GRATIS</span>
                                    </div>
                                </div>
                                <div class="pt-1.5">
                                    <span class="block text-[9px] uppercase tracking-wider text-emerald-300/80 font-bold">Estimasi Total Tagihan</span>
                                    <span id="live-total" class="text-xl font-black text-emerald-400 tracking-tight">Rp 575.000</span>
                                </div>
                            </div>

                        </div>


                        <!-- RIGHT COLUMN: Wizard Steps Form Card -->
                        <div class="lg:col-span-8 bg-white border border-gray-100 shadow-xl shadow-gray-200/40 rounded-2xl p-5 sm:p-7 relative overflow-hidden">
                            <div class="absolute -top-12 -right-12 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>

                            <form id="wizard-form" onsubmit="event.preventDefault();">
                                <!-- STEP 1: PROFIL & BERKAS -->
                                <div id="wizard-step-1" class="space-y-6 transition-all duration-300">
                                    <!-- Data Diri Section -->
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-950 flex items-center gap-2 mb-3">
                                            <span class="w-1 h-4 bg-emerald-600 rounded-full"></span>
                                            1. Data Diri & Profil Penulis
                                        </h3>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Nama Pena / Nama Asli <span class="text-red-500">*</span></label>
                                                <input type="text" id="penulis-nama" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: Prof. Dr. Ibnu Chaldun">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Kontak / WhatsApp <span class="text-red-500">*</span></label>
                                                <input type="text" id="penulis-kontak" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: 081234567890">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Email Aktif <span class="text-red-500">*</span></label>
                                                <input type="email" id="penulis-email" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: email@anda.com">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Nomor Rekening Penulis (Untuk Royalti) <span class="text-red-500">*</span></label>
                                                <input type="text" id="penulis-rekening" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: Bank BCA - 1234567890 - a.n. Penulis">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <div class="flex justify-between items-center mb-1">
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700">Biografi Singkat (100–150 Kata) <span class="text-red-500">*</span></label>
                                                    <span id="biografi-count" class="text-[9px] text-gray-400 font-semibold">0 kata</span>
                                                </div>
                                                <textarea id="penulis-biografi" required rows="2.5" oninput="countWords()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Tulis biografi singkat Anda di sini yang mencakup latar belakang akademis/karya tulis Anda..."></textarea>
                                                <span class="text-[9px] text-gray-400 mt-1 block">Tulis profil singkat untuk dicantumkan di halaman belakang buku.</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Berkas Naskah Section -->
                                    <div class="pt-5 border-t border-gray-100">
                                        <h3 class="text-sm font-bold text-gray-950 flex items-center gap-2 mb-3">
                                            <span class="w-1 h-4 bg-emerald-600 rounded-full"></span>
                                            2. Berkas Naskah Siap Cetak (Manuskrip)
                                        </h3>
                                        <div class="space-y-3.5">
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Judul & Subjudul Buku <span class="text-red-500">*</span></label>
                                                <input type="text" id="buku-judul" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: Metodologi Riset Modern: Teori & Aplikasi">
                                            </div>
                                            
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div class="bg-gray-50/50 border border-gray-150 rounded-xl p-3 flex items-start gap-2.5">
                                                    <input type="checkbox" id="check-persembahan" checked class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500/20 mt-0.5">
                                                    <div>
                                                        <label for="check-persembahan" class="block text-xs font-bold text-gray-900 cursor-pointer">Halaman Persembahan / Kata Pengantar</label>
                                                        <p class="text-[10px] text-gray-500 mt-0.5">Teks sambutan atau kata pengantar sudah siap.</p>
                                                    </div>
                                                </div>
                                                <div class="bg-gray-50/50 border border-gray-150 rounded-xl p-3 flex items-start gap-2.5">
                                                    <input type="checkbox" id="check-daftarisi" checked class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500/20 mt-0.5">
                                                    <div>
                                                        <label for="check-daftarisi" class="block text-xs font-bold text-gray-900 cursor-pointer">Struktur Daftar Isi Buku</label>
                                                        <p class="text-[10px] text-gray-500 mt-0.5">Kerangka bab naskah sudah lengkap dan tertata.</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Sinopsis Singkat / Blurb (Untuk Cover Belakang) <span class="text-red-500">*</span></label>
                                                <textarea id="buku-sinopsis" required rows="2.5" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Tulis sinopsis ringkas 2-3 paragraf sebagai materi promosi cover belakang buku..."></textarea>
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Format File Final <span class="text-red-500">*</span></label>
                                                    <select id="buku-format" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs">
                                                        <option value="Microsoft Word (.docx)">Microsoft Word (.docx) - Mentah</option>
                                                        <option value="PDF (.pdf)">PDF (.pdf) - Sudah Siap Layout</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Foto Profil Penulis (Untuk Cover Belakang) <span class="text-red-500">*</span></label>
                                                    <input type="file" id="penulis-foto" required class="w-full px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Syarat Registrasi ISBN Section -->
                                    <div class="pt-5 border-t border-gray-100">
                                        <h3 class="text-sm font-bold text-gray-950 flex items-center gap-2 mb-3">
                                            <span class="w-1 h-4 bg-emerald-600 rounded-full"></span>
                                            3. Syarat Registrasi ISBN (Perpusnas RI)
                                        </h3>
                                        <p class="text-[10px] text-gray-500 mb-3">Pilih dan centang kelengkapan administrasi ISBN yang telah disiapkan:</p>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <label class="bg-gray-50/50 border border-gray-150 hover:border-emerald-500/20 rounded-xl p-3 flex items-start gap-2.5 cursor-pointer transition-all duration-200 select-none">
                                                <input type="checkbox" id="check-keaslian" checked class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500/20 mt-0.5">
                                                <div>
                                                    <span class="block text-xs font-bold text-gray-900">Surat Keaslian Karya</span>
                                                    <span class="block text-[9px] text-gray-500 mt-0.5">Dokumen bermeterai Rp10.000 (Non-Plagiarisme).</span>
                                                </div>
                                            </label>
                                            <label class="bg-gray-50/50 border border-gray-150 hover:border-emerald-500/20 rounded-xl p-3 flex items-start gap-2.5 cursor-pointer transition-all duration-200 select-none">
                                                <input type="checkbox" id="check-ktp" checked class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500/20 mt-0.5">
                                                <div>
                                                    <span class="block text-xs font-bold text-gray-900">KTP Penulis</span>
                                                    <span class="block text-[9px] text-gray-500 mt-0.5">Salinan kartu identitas resmi untuk arsip negara.</span>
                                                </div>
                                            </label>
                                            <label class="bg-gray-50/50 border border-gray-150 hover:border-emerald-500/20 rounded-xl p-3 flex items-start gap-2.5 cursor-pointer transition-all duration-200 select-none">
                                                <input type="checkbox" id="check-imprint" checked class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500/20 mt-0.5">
                                                <div>
                                                    <span class="block text-xs font-bold text-gray-900">Halaman Judul & Hak Cipta</span>
                                                    <span class="block text-[9px] text-gray-500 mt-0.5">Lembar imprint penerbit resmi.</span>
                                                </div>
                                            </label>
                                            <label class="bg-gray-50/50 border border-gray-150 hover:border-emerald-500/20 rounded-xl p-3 flex items-start gap-2.5 cursor-pointer transition-all duration-200 select-none">
                                                <input type="checkbox" id="check-perpusnas" checked class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500/20 mt-0.5">
                                                <div>
                                                    <span class="block text-xs font-bold text-gray-900">Daftar Isi & Sinopsis Terpisah</span>
                                                    <span class="block text-[9px] text-gray-500 mt-0.5">Dokumen wajib untuk upload portal Perpusnas.</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Step 1 Nav -->
                                    <div class="flex justify-end pt-5 border-t border-gray-100">
                                        <button type="button" onclick="nextStep(2)" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-md shadow-emerald-600/10 hover:translate-y-[-1px]">
                                            Lanjut ke Spesifikasi &rarr;
                                        </button>
                                    </div>
                                </div>

                                <!-- STEP 2: SPESIFIKASI BUKU -->
                                <div id="wizard-step-2" class="space-y-6 hidden transition-all duration-300">
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-950 flex items-center gap-2 mb-3">
                                            <span class="w-1 h-4 bg-emerald-600 rounded-full"></span>
                                            4. Kategori Buku & Estimasi Cetak
                                        </h3>
                                        
                                        <!-- Kategori Buku Radio Cards -->
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-2">Pilih Kategori Buku <span class="text-red-500">*</span></label>
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="kategori-buku" value="nonfiksi" checked onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">Buku Non-Fiksi</span>
                                                <span class="block text-[9px] text-gray-500 mt-0.5">Buku referensi, monograf, diktat, ajar, dsb.</span>
                                            </label>
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="kategori-buku" value="fiksi" onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">Buku Fiksi</span>
                                                <span class="block text-[9px] text-gray-500 mt-0.5">Novel, cerpen, antologi puisi, dsb.</span>
                                            </label>
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="kategori-buku" value="kti" onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">Konversi KTI</span>
                                                <span class="block text-[9px] text-gray-500 mt-0.5">Tesis, Disertasi, atau Skripsi yang dikonversi.</span>
                                            </label>
                                        </div>

                                        <!-- Jumlah Cetak Radio Cards -->
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-2">Pilih Paket Cetak / Jumlah Eksemplar <span class="text-red-500">*</span></label>
                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="jumlah-cetak" value="ebook" checked onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">E-Book</span>
                                                <span id="price-ebook" class="block text-[10px] font-extrabold text-emerald-700 mt-1.5">Rp 575.000</span>
                                            </label>
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="jumlah-cetak" value="5" onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">5 Eks</span>
                                                <span id="price-5" class="block text-[10px] font-extrabold text-emerald-700 mt-1.5">Rp 850.000</span>
                                            </label>
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="jumlah-cetak" value="10" onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">10 Eks</span>
                                                <span id="price-10" class="block text-[10px] font-extrabold text-emerald-700 mt-1.5">Rp 1.075.000</span>
                                            </label>
                                            <label class="relative flex flex-col p-3 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500/30 transition-all select-none">
                                                <input type="radio" name="jumlah-cetak" value="50" onclick="calculatePrice()" class="absolute right-3 top-3 w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500/20">
                                                <span class="block text-xs font-bold text-gray-950">50 Eks</span>
                                                <span id="price-50" class="block text-[10px] font-extrabold text-emerald-700 mt-1.5">Rp 3.850.000</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Spesifikasi Teknis Cetak -->
                                    <div class="pt-5 border-t border-gray-100">
                                        <h3 class="text-sm font-bold text-gray-950 flex items-center gap-2 mb-3">
                                            <span class="w-1 h-4 bg-emerald-600 rounded-full"></span>
                                            5. Spesifikasi Teknis Cetak Buku
                                        </h3>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Ukuran Buku <span class="text-red-500">*</span></label>
                                                <select id="spec-ukuran" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs">
                                                    <option value="A5 (14.8 x 21 cm)">A5 (14.8 x 21 cm) - Standar Fiksi/Monograf</option>
                                                    <option value="UNESCO (15.5 x 23 cm)">UNESCO (15.5 x 23 cm) - Standar Buku Ajar</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Jenis Kertas Isi <span class="text-red-500">*</span></label>
                                                <select id="spec-kertas" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs">
                                                    <option value="Bookpaper 57gsm (Kuning Gading)">Bookpaper 57gsm (Ringan & Nyaman Dibaca)</option>
                                                    <option value="HVS 80gsm (Putih Standar)">HVS 80gsm (Putih & Lebih Tebal)</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Jenis Cetak Isi <span class="text-red-500">*</span></label>
                                                <select id="spec-cetak" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs">
                                                    <option value="Hitam Putih (BW)">Hitam Putih (Black & White)</option>
                                                    <option value="Berwarna (Full Color)">Berwarna (Full Color) - *Ada biaya tambahan layout</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Jenis Cover & Laminasi <span class="text-red-500">*</span></label>
                                                <select id="spec-cover" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs">
                                                    <option value="Art Carton 260gsm - Laminasi Doff (Matte)">Art Carton 260gsm - Laminasi Doff (Matte)</option>
                                                    <option value="Art Carton 260gsm - Laminasi Glossy">Art Carton 260gsm - Laminasi Glossy (Mengkilap)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step 2 Nav -->
                                    <div class="flex justify-between pt-5 border-t border-gray-100">
                                        <button type="button" onclick="nextStep(1)" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all hover:translate-y-[-1px] text-xs">
                                            &larr; Kembali
                                        </button>
                                        <button type="button" onclick="nextStep(3)" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-all shadow-md shadow-emerald-600/10 hover:translate-y-[-1px] text-xs">
                                            Hitung Invoice &rarr;
                                        </button>
                                    </div>
                                </div>

                                <!-- STEP 3: INVOICE & SEND -->
                                <div id="wizard-step-3" class="space-y-6 hidden transition-all duration-300">
                                    <!-- Print Wrapper Card -->
                                    <div id="invoice-print-area" class="bg-gray-950 text-white rounded-2xl p-5 sm:p-6 relative overflow-hidden shadow-2xl border border-gray-800 transition-all duration-500">
                                        
                                        <!-- Lunas Stamp Visual (Watermark behind text) -->
                                        <div id="lunas-stamp" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 border-8 border-emerald-500/15 text-emerald-500/15 rounded-full flex items-center justify-center font-black text-4xl uppercase tracking-widest rotate-12 select-none pointer-events-none opacity-0 transition-all duration-500 scale-150 z-0">
                                            LUNAS
                                        </div>

                                        <!-- Watermark Logo -->
                                        <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-emerald-600/5 rounded-full flex items-center justify-center text-emerald-500/5 font-bold text-[140px] pointer-events-none select-none">
                                            U
                                        </div>
                                        
                                        <!-- Invoice Header -->
                                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-5 border-b border-gray-800 relative z-10">
                                            <div>
                                                <span class="text-[8px] uppercase tracking-widest bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded-full font-bold">ESTIMASI INVOICE PENERBITAN</span>
                                                <h4 id="invoice-no" class="text-[10px] font-mono text-gray-500 mt-1.5">#INV-UIC-2026-XXXX</h4>
                                            </div>
                                            <div class="text-left sm:text-right">
                                                <span class="block text-base font-black tracking-tight text-emerald-400">UIC PRESS</span>
                                                <span class="block text-[8px] text-gray-500">Universitas Ibnu Chaldun Jakarta</span>
                                            </div>
                                        </div>

                                        <!-- Invoice Info Grid -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 text-[10px] border-b border-gray-800 relative z-10">
                                            <div class="space-y-0.5">
                                                <span class="block text-[9px] uppercase tracking-wider text-gray-500 font-bold mb-1">Ditujukan Kepada Penulis:</span>
                                                <span id="inv-penulis-nama" class="block font-bold text-white text-xs">-</span>
                                                <span id="inv-penulis-kontak" class="block text-gray-400">-</span>
                                                <span id="inv-penulis-email" class="block text-gray-400">-</span>
                                            </div>
                                            <div class="space-y-0.5">
                                                <span class="block text-[9px] uppercase tracking-wider text-gray-500 font-bold mb-1">Detail Buku:</span>
                                                <span id="inv-buku-judul" class="block font-bold text-white text-xs">-</span>
                                                <span id="inv-buku-kategori" class="block text-emerald-400 font-bold uppercase">-</span>
                                                <span id="inv-buku-format" class="block text-gray-400">-</span>
                                            </div>
                                        </div>

                                        <!-- Technical Specs (Redesigned to avoid title border overlap) -->
                                        <div class="bg-gray-900/40 rounded-xl p-4 border border-gray-800/40 text-[10px] space-y-3.5 my-4 relative z-10">
                                            <div class="flex items-center gap-2 pb-2 border-b border-gray-800/40">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                <span class="font-extrabold text-[9px] uppercase tracking-wider text-emerald-400">Spesifikasi Cetak</span>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-gray-300">
                                                <div class="flex items-center justify-between sm:justify-start gap-2"><span class="text-gray-500 min-w-[100px]">Ukuran Buku:</span> <span id="inv-spec-ukuran" class="font-bold text-white">-</span></div>
                                                <div class="flex items-center justify-between sm:justify-start gap-2"><span class="text-gray-500 min-w-[100px]">Jenis Kertas Isi:</span> <span id="inv-spec-kertas" class="font-bold text-white">-</span></div>
                                                <div class="flex items-center justify-between sm:justify-start gap-2"><span class="text-gray-500 min-w-[100px]">Jenis Cetak Isi:</span> <span id="inv-spec-cetak" class="font-bold text-white">-</span></div>
                                                <div class="flex items-center justify-between sm:justify-start gap-2"><span class="text-gray-500 min-w-[100px]">Cover &amp; Laminasi:</span> <span id="inv-spec-cover" class="font-bold text-white">-</span></div>
                                            </div>
                                        </div>

                                        <!-- Pricing Table -->
                                        <div class="pt-2 relative z-10">
                                            <div class="flex justify-between items-center text-[10px] mb-1.5 text-gray-400">
                                                <span>Paket Penerbitan & Cetak (<span id="inv-paket-label">-</span>)</span>
                                                <span id="inv-paket-harga" class="text-white font-semibold">-</span>
                                            </div>
                                            <div class="flex justify-between items-center text-[10px] mb-3.5 text-gray-400">
                                                <span>Layanan Registrasi ISBN & Keanggotaan Perpusnas</span>
                                                <span class="text-emerald-400 font-bold">GRATIS (INDIE PACKAGE)</span>
                                            </div>
                                            <div class="flex justify-between items-center text-sm font-bold border-t border-gray-850 pt-3 text-white">
                                                <span>Total Estimasi Biaya</span>
                                                <span id="inv-total-tagihan" class="text-emerald-400 text-lg font-black">-</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- DUMMY PAYMENT SIMULATOR BOX (Simulasi Pembayaran Instan) -->
                                    <div id="payment-simulator" class="bg-gray-50 border border-gray-150 rounded-2xl p-4 space-y-3">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                            <h5 class="text-xs font-bold text-gray-900">Simulasi Pembayaran (Dummy Gateway)</h5>
                                        </div>
                                        <p class="text-[10px] text-gray-500 leading-relaxed">Pilih salah satu metode pembayaran di bawah untuk menguji alur sukses secara instan, mengaktifkan status <strong>LUNAS</strong>, dan membuka opsi cetak PDF:</p>
                                        
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            <label class="bg-white border border-gray-200 hover:border-emerald-500/20 rounded-xl p-2.5 flex items-center gap-2 cursor-pointer transition-all duration-200 select-none">
                                                <input type="radio" name="payment-method" value="bca" checked class="w-4 h-4 text-emerald-600 focus:ring-emerald-500/20">
                                                <span class="text-[11px] font-bold text-gray-800">Virtual Account BCA</span>
                                            </label>
                                            <label class="bg-white border border-gray-200 hover:border-emerald-500/20 rounded-xl p-2.5 flex items-center gap-2 cursor-pointer transition-all duration-200 select-none">
                                                <input type="radio" name="payment-method" value="qris" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500/20">
                                                <span class="text-[11px] font-bold text-gray-800">QRIS E-Wallet</span>
                                            </label>
                                        </div>

                                        <button type="button" onclick="processPaymentSim()" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition-all shadow-md shadow-emerald-600/10 flex items-center justify-center">
                                            Konfirmasi & Bayar Simulasi
                                        </button>
                                    </div>

                                    <!-- Step 3 Action Navigation -->
                                    <div class="flex justify-between items-center pt-5 border-t border-gray-100">
                                        <button type="button" id="btn-back-step3" onclick="nextStep(2)" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all hover:translate-y-[-1px] text-xs">
                                            &larr; Kembali
                                        </button>

                                        <!-- Hidden Action Buttons, only shown after successful dummy payment -->
                                        <div id="paid-action-buttons" class="hidden flex flex-wrap gap-2.5">
                                            <button type="button" onclick="printInvoice()" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-bold rounded-xl transition-all flex items-center gap-1.5 text-xs shadow-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829C6.48 13.86 6.24 13.892 6 13.926m.72-.097a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0a2.25 2.25 0 01-2.24 2.156H8.58A2.25 2.25 0 016.34 18m11.32 0h-11.32m9.47-14.829l1.72 4.56m-8.19-4.56l-1.72 4.56m12.72.047a2.25 2.25 0 10-4.5 0M8.58 4.25h6.84m-8.19 0h-.008a2.25 2.25 0 00-2.243 2.077L4.5 12h15l-.65-5.673a2.25 2.25 0 00-2.242-2.077h-.008" />
                                                </svg>
                                                Cetak PDF
                                            </button>
                                            <button type="button" onclick="submitPengajuan()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-all flex items-center gap-1.5 text-xs shadow-lg shadow-emerald-600/10">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                                                    <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.907h.004c4.368 0 7.926-3.558 7.93-7.93a7.9 7.9 0 0 0-2.327-5.602zM7.994 14.52a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.69-4.98c-.202-.1-1.195-.59-1.378-.657-.183-.067-.317-.1-.449.1-.132.2-.511.644-.627.778-.115.133-.23.15-.43.05-.2-.1-.843-.311-1.605-.985-.592-.528-.992-1.18-.108-1.28l.381-.443c.125-.135.166-.228.25-.38.082-.15.04-.28-.02-.38-.06-.1-.45-1.08-.617-1.48-.162-.39-.327-.336-.45-.342-.123-.006-.265-.007-.407-.007a.8.8 0 0 0-.58.27c-.2.23-.763.746-.763 1.819s.776 2.115.884 2.26c.11.144 1.527 2.33 3.697 3.267.517.223.92.356 1.235.457.52.164.992.14 1.365.084.417-.06 1.195-.49 1.362-.962.167-.472.167-.878.117-.962-.05-.084-.183-.1-.383-.2z"/>
                                                </svg>
                                                Kirim Berkas (WhatsApp)
                                            </button>
                                        </div>

                                        <!-- Default Submit (Hidden after Payment Success) -->
                                        <button type="button" id="btn-submit-wizard" onclick="alert('Silakan lakukan simulasi pembayaran terlebih dahulu untuk meresmikan invoice Anda.')" class="px-5 py-2.5 bg-emerald-600/50 cursor-not-allowed text-white font-bold rounded-xl transition-all text-xs flex items-center gap-1.5 shadow-sm">
                                            Kirim Pengajuan Penerbitan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </section>

            <!-- SECTION 2: HARGA PROMO -->
            <section id="katalog" class="scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Harga Promo</h2>
                        <div class="w-12 h-1 bg-emerald-600 mt-3 rounded-full"></div>
                    </div>
                    <a href="#" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 mt-4 sm:mt-0">
                        Lihat Semua Promo 
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <!-- Book 1 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <!-- Book Cover Mockup -->
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-indigo-700 to-blue-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">PROMO</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Kecerdasan Buatan di Pendidikan Tinggi</h4>
                                <span class="text-[9px] font-medium opacity-80">Prof. Dr. Ir. Budi Santoso</span>
                            </div>
                            
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Kecerdasan Buatan di Pendidikan Tinggi</h3>
                                <p class="text-xs text-gray-400">Prof. Dr. Ir. Budi Santoso</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] text-gray-400 line-through">Rp 120.000</span>
                                <span class="block text-sm font-bold text-emerald-600">Rp 85.000</span>
                            </div>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 2 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <!-- Book Cover Mockup -->
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-rose-700 to-amber-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">PROMO</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Manajemen Bisnis Era Distrupsi Digital</h4>
                                <span class="text-[9px] font-medium opacity-80">Rahmat Wijaya, M.B.A.</span>
                            </div>
                            
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Manajemen Bisnis Era Distrupsi</h3>
                                <p class="text-xs text-gray-400">Rahmat Wijaya, M.B.A.</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] text-gray-400 line-through">Rp 115.000</span>
                                <span class="block text-sm font-bold text-emerald-600">Rp 79.000</span>
                            </div>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 3 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <!-- Book Cover Mockup -->
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-emerald-700 to-cyan-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">PROMO</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Teori & Praktek Kimia Analisis Organik</h4>
                                <span class="text-[9px] font-medium opacity-80">Dr. Sarah Fitriani, M.Sc.</span>
                            </div>
                            
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Teori & Praktek Kimia Analisis</h3>
                                <p class="text-xs text-gray-400">Dr. Sarah Fitriani, M.Sc.</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] text-gray-400 line-through">Rp 150.000</span>
                                <span class="block text-sm font-bold text-emerald-600">Rp 105.000</span>
                            </div>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 4 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <!-- Book Cover Mockup -->
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-violet-700 to-indigo-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">PROMO</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Pengantar Sosiologi Kebudayaan Modern</h4>
                                <span class="text-[9px] font-medium opacity-80">Prof. H. Ahmad Dahlan</span>
                            </div>
                            
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Pengantar Sosiologi Kebudayaan</h3>
                                <p class="text-xs text-gray-400">Prof. H. Ahmad Dahlan</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] text-gray-400 line-through">Rp 95.000</span>
                                <span class="block text-sm font-bold text-emerald-600">Rp 65.000</span>
                            </div>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 5 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <!-- Book Cover Mockup -->
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-fuchsia-700 to-purple-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">PROMO</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Perkembangan Hukum Bisnis Internasional</h4>
                                <span class="text-[9px] font-medium opacity-80">Aulia Rahman, S.H., LL.M.</span>
                            </div>
                            
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Perkembangan Hukum Bisnis</h3>
                                <p class="text-xs text-gray-400">Aulia Rahman, S.H., LL.M.</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] text-gray-400 line-through">Rp 130.000</span>
                                <span class="block text-sm font-bold text-emerald-600">Rp 90.000</span>
                            </div>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: SEGERA TERBIT -->
            <section class="scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Segera Terbit</h2>
                        <div class="w-12 h-1 bg-emerald-600 mt-3 rounded-full"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <!-- Book 1 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-slate-600 to-slate-800 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">SOON</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Pengantar Komputasi Awan untuk Pemula</h4>
                                <span class="text-[9px] font-medium opacity-80">Dian K., M.T.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Pengantar Komputasi Awan</h3>
                                <p class="text-xs text-gray-400">Dian K., M.T.</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <span class="inline-flex w-full items-center justify-center py-2 bg-gray-50 text-xs font-semibold text-gray-600 rounded-lg">
                                Estimasi Juli 2026
                            </span>
                        </div>
                    </div>

                    <!-- Book 2 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-amber-700 to-orange-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">SOON</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Ekonomi Makro: Kebijakan fiskal & Moneter</h4>
                                <span class="text-[9px] font-medium opacity-80">Prof. Dr. Sri Mulyono</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Ekonomi Makro: Kebijakan Fiskal</h3>
                                <p class="text-xs text-gray-400">Prof. Dr. Sri Mulyono</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <span class="inline-flex w-full items-center justify-center py-2 bg-gray-50 text-xs font-semibold text-gray-600 rounded-lg">
                                Estimasi Juli 2026
                            </span>
                        </div>
                    </div>

                    <!-- Book 3 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-green-700 to-emerald-950 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">SOON</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Ekologi dan Konservasi Hutan Tropis</h4>
                                <span class="text-[9px] font-medium opacity-80">Ir. Haryanto, M.Si.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Ekologi dan Konservasi Hutan</h3>
                                <p class="text-xs text-gray-400">Ir. Haryanto, M.Si.</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <span class="inline-flex w-full items-center justify-center py-2 bg-gray-50 text-xs font-semibold text-gray-600 rounded-lg">
                                Estimasi Agustus 2026
                            </span>
                        </div>
                    </div>

                    <!-- Book 4: Highlighted Card (Blue Outline/Glow) -->
                    <div class="book-card flex flex-col justify-between bg-blue-50/20 border-2 border-blue-500 rounded-2xl p-4 shadow-[0_0_20px_rgba(59,130,246,0.1)] hover:shadow-[0_0_25px_rgba(59,130,246,0.25)] transition-all duration-300 scale-[1.03] relative">
                        <div class="absolute -top-3 right-4 bg-blue-600 text-white text-[9px] font-extrabold tracking-widest px-2.5 py-1 rounded-full uppercase shadow-md shadow-blue-500/20">
                            Pre-Order
                        </div>
                        <div>
                            <!-- Highlighted Cover -->
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-blue-600 to-indigo-950 text-white p-4 flex flex-col justify-between shadow-xl book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">PRE-ORDER</span>
                                <h4 class="serif-title text-sm font-extrabold leading-tight line-clamp-3">Arsitektur Rekayasa Perangkat Lunak Skala Besar</h4>
                                <span class="text-[9px] font-medium opacity-80">Gunawan Wibisono, Ph.D.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                    <h3 class="font-bold text-blue-950 text-sm line-clamp-1">Arsitektur Perangkat Lunak</h3>
                                </div>
                                <p class="text-xs text-blue-700/80 font-medium">Gunawan Wibisono, Ph.D.</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <button class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-xs font-bold text-white rounded-lg shadow-md shadow-blue-500/20 transition-all">
                                Ajukan Pre-Order
                            </button>
                        </div>
                    </div>

                    <!-- Book 5 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-pink-700 to-red-900 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max">SOON</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Filsafat Pendidikan Pancasila & Kewarganegaraan</h4>
                                <span class="text-[9px] font-medium opacity-80">Dr. M. Sukarno</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Filsafat Pendidikan Pancasila</h3>
                                <p class="text-xs text-gray-400">Dr. M. Sukarno</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <span class="inline-flex w-full items-center justify-center py-2 bg-gray-50 text-xs font-semibold text-gray-600 rounded-lg">
                                Estimasi September 2026
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 4: BUKU TERBARU -->
            <section class="scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Buku Terbaru</h2>
                        <div class="w-12 h-1 bg-emerald-600 mt-3 rounded-full"></div>
                    </div>
                    <a href="{{ $baseUrl }}/index.php/cari-buku" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 mt-4 sm:mt-0">
                        Lihat Semua Buku 
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <!-- Book 1 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-indigo-800 to-indigo-950 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-emerald-500 text-white px-2 py-0.5 rounded-full w-max font-bold">BARU</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Algoritma & Struktur Data Dengan Python</h4>
                                <span class="text-[9px] font-medium opacity-80">Rudi Hermawan, S.Kom., M.T.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Algoritma & Struktur Data</h3>
                                <p class="text-xs text-gray-400">Rudi Hermawan, S.Kom., M.T.</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-900">Rp 110.000</span>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 2 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-emerald-800 to-teal-950 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-emerald-500 text-white px-2 py-0.5 rounded-full w-max font-bold">BARU</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Konservasi Lingkungan Kawasan Pesisir</h4>
                                <span class="text-[9px] font-medium opacity-80">Dr. Ir. Fitria Handayani</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Konservasi Lingkungan Pesisir</h3>
                                <p class="text-xs text-gray-400">Dr. Ir. Fitria Handayani</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-900">Rp 125.000</span>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 3 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-violet-800 to-fuchsia-950 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-emerald-500 text-white px-2 py-0.5 rounded-full w-max font-bold">BARU</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Antropologi Masyarakat Digital & Modernitas</h4>
                                <span class="text-[9px] font-medium opacity-80">Lilik Prasetyo, M.A.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Antropologi Masyarakat Digital</h3>
                                <p class="text-xs text-gray-400">Lilik Prasetyo, M.A.</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-900">Rp 98.000</span>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 4 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-cyan-800 to-blue-950 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-emerald-500 text-white px-2 py-0.5 rounded-full w-max font-bold">BARU</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Dasar-Dasar Keamanan Siber Bagi Organisasi</h4>
                                <span class="text-[9px] font-medium opacity-80">Agus Setiawan, M.T.I.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Dasar Keamanan Siber</h3>
                                <p class="text-xs text-gray-400">Agus Setiawan, M.T.I.</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-900">Rp 115.000</span>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Book 5 -->
                    <div class="book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br from-yellow-700 to-amber-950 text-white p-4 flex flex-col justify-between shadow-md book-cover">
                                <span class="text-[9px] tracking-widest uppercase bg-emerald-500 text-white px-2 py-0.5 rounded-full w-max font-bold">BARU</span>
                                <h4 class="serif-title text-sm font-bold leading-tight line-clamp-3">Teori Hukum Tata Negara Pasca Reformasi</h4>
                                <span class="text-[9px] font-medium opacity-80">Dr. Heri Hermawan, S.H.</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-sm line-clamp-1">Teori Hukum Tata Negara</h3>
                                <p class="text-xs text-gray-400">Dr. Heri Hermawan, S.H.</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-900">Rp 140.000</span>
                            <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══ KENAPA UIC PRESS ═══ --}}
            <section class="py-20 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-4">Keunggulan Kami</span>
                            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight mb-4">Kenapa Memilih UIC Press?</h2>
                            <p class="text-gray-500 text-base leading-relaxed mb-8">Sebagai unit penerbitan instansi resmi Universitas Ibnu Chaldun Jakarta, kami menjamin kualitas, legalitas, dan profesionalisme di setiap buku yang kami terbitkan.</p>
                            <a href="{{ $baseUrl }}/index.php/panduan" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">
                                Lihat Panduan Penerbitan
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            @php
                            $benefits = [
                                ['fluent:certificate-24-filled','#059669','ISBN Resmi Perpusnas RI','Setiap buku mendapatkan nomor ISBN yang terdaftar secara resmi di Perpustakaan Nasional RI.'],
                                ['fluent:shield-checkmark-24-filled','#3b82f6','Hak Cipta Terlindungi','Proses pengurusan KI (Kekayaan Intelektual) tersedia untuk melindungi karya Anda.'],
                                ['fluent:people-team-24-filled','#8b5cf6','Tim Editor Profesional','Naskah Anda ditangani oleh editor akademik berpengalaman di bidangnya.'],
                                ['fluent:print-24-filled','#f59e0b','Cetak On-Demand','Cetak sesuai kebutuhan tanpa minimum stok berlebih yang membuang anggaran.'],
                                ['fluent:phone-chat-24-filled','#10b981','Konsultasi Gratis','Diskusi kebutuhan penerbitan Anda tanpa biaya sebelum memutuskan paket.'],
                                ['fluent:rocket-24-filled','#ef4444','Proses Transparan','Pantau progress pengerjaan buku Anda secara real-time kapan saja dan di mana saja.'],
                            ];
                            @endphp
                            @foreach($benefits as $b)
                            <div class="group p-5 rounded-2xl border border-gray-100 hover:border-emerald-200 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 bg-white">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:{{ $b[1] }}15">
                                    <iconify-icon icon="{{ $b[0] }}" style="font-size:20px;color:{{ $b[1] }}"></iconify-icon>
                                </div>
                                <h3 class="text-sm font-bold text-gray-800 mb-1">{{ $b[2] }}</h3>
                                <p class="text-xs text-gray-500 leading-relaxed">{{ $b[3] }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══ TESTIMONIALS ═══ --}}
            <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-12">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-4">Testimoni</span>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">Kata Penulis Kami</h2>
                        <p class="text-gray-500 mt-2 text-base">Bergabung bersama ratusan dosen dan akademisi yang telah mempercayakan penerbitan buku kepada UIC Press.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @php
                        $testimonials = [
                            ['Dr. Budi Pratama, M.E.','Dosen Fakultas Ekonomi UIC','B','#059669','Proses penerbitan sangat terstruktur dan profesional. Tim editor sangat membantu dalam merapikan naskah saya. Buku terbit tepat waktu sesuai jadwal yang dijanjikan. Sangat direkomendasikan!',5],
                            ['Prof. Sari Dewi, Ph.D.','Guru Besar Ilmu Hukum','S','#3b82f6','Saya sudah menerbitkan 3 buku melalui UIC Press. Kualitas cetak sangat baik dan proses ISBN sangat cepat. Layanan after-sales juga responsif. Pasti akan kembali menerbitkan buku lagi di sini.',5],
                            ['Dr. Hendra Wijaya, M.T.','Dosen Teknik Informatika','H','#8b5cf6','Sebagai dosen, saya sangat terbantu dengan fitur pantau progres. Saya bisa memantau perkembangan buku saya setiap saat tanpa harus terus menghubungi admin. Sistem yang sangat modern!',5],
                        ];
                        @endphp
                        @foreach($testimonials as $t)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 p-6 flex flex-col">
                            <div class="flex gap-1 mb-4">
                                @for($s=0; $s<$t[5]; $s++)
                                <iconify-icon icon="fluent:star-16-filled" style="font-size:16px;color:#fbbf24"></iconify-icon>
                                @endfor
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed flex-1 mb-6">"{{ $t[3] }}"</p>
                            <div class="flex items-center gap-3 border-t border-gray-50 pt-4">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0" style="background:{{ $t[4] }}">{{ $t[2] }}</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $t[0] }}</p>
                                    <p class="text-xs text-gray-400">{{ $t[1] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ═══ PRICE CALCULATOR ═══ --}}
            <section class="py-20 bg-white" id="kalkulator-harga">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wider mb-4">
                            <iconify-icon icon="fluent:calculator-24-regular"></iconify-icon> Kalkulator Estimasi
                        </span>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">Estimasi Biaya Penerbitan</h2>
                        <p class="text-gray-500 mt-2">Hitung estimasi biaya secara mandiri sebelum memutuskan untuk mendaftar.</p>
                    </div>

                    <div class="bg-gradient-to-br from-slate-50 to-white border border-gray-100 rounded-3xl p-8 shadow-xl shadow-emerald-950/5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Inputs -->
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jumlah Halaman Naskah</label>
                                    <input type="range" id="calc-pages" min="60" max="500" value="150" step="10" class="w-full accent-emerald-600" oninput="calcHarga()">
                                    <div class="flex justify-between text-xs text-gray-400 mt-1"><span>60 hal.</span><span id="pages-label" class="font-bold text-emerald-600">150 hal.</span><span>500 hal.</span></div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jumlah Eksemplar Cetak</label>
                                    <input type="range" id="calc-copies" min="10" max="200" value="50" step="5" class="w-full accent-emerald-600" oninput="calcHarga()">
                                    <div class="flex justify-between text-xs text-gray-400 mt-1"><span>10 eks.</span><span id="copies-label" class="font-bold text-emerald-600">50 eks.</span><span>200 eks.</span></div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jenis Cover</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="calc-cover" value="softcover" class="sr-only" checked>
                                            <div class="cover-opt p-3 border-2 border-emerald-500 rounded-xl text-center text-xs font-bold text-emerald-700 bg-emerald-50" id="opt-softcover" onclick="selectCover('softcover')">Softcover Doff</div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="calc-cover" value="hardcover" class="sr-only">
                                            <div class="cover-opt p-3 border-2 border-gray-200 rounded-xl text-center text-xs font-bold text-gray-500 bg-white" id="opt-hardcover" onclick="selectCover('hardcover')">Hardcover Glossy</div>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jenis Cetak Isi</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-3 border-2 border-emerald-500 rounded-xl text-center text-xs font-bold text-emerald-700 bg-emerald-50 cursor-pointer" id="opt-bw" onclick="selectPrint('bw')">Hitam Putih</div>
                                        <div class="p-3 border-2 border-gray-200 rounded-xl text-center text-xs font-bold text-gray-500 bg-white cursor-pointer" id="opt-color" onclick="selectPrint('color')">Full Color</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Result -->
                            <div class="flex flex-col">
                                <div class="flex-1 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">
                                    <div>
                                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Rekomendasi Paket</div>
                                        <div id="calc-package" class="text-lg font-extrabold text-emerald-700 mb-4 flex items-center gap-2">
                                            <iconify-icon icon="fluent:star-16-filled" style="color:#fbbf24"></iconify-icon> Standard Package
                                        </div>

                                        <div class="space-y-2 mb-4">
                                            <div class="flex justify-between text-sm"><span class="text-gray-500">Biaya Produksi</span><span id="calc-prod" class="font-bold text-gray-800">Rp 2.500.000</span></div>
                                            <div class="flex justify-between text-sm"><span class="text-gray-500">Biaya Cetak</span><span id="calc-print" class="font-bold text-gray-800">Rp 1.750.000</span></div>
                                            <div class="flex justify-between text-sm"><span class="text-gray-500">ISBN & Admin</span><span id="calc-isbn" class="font-bold text-gray-800">Rp 500.000</span></div>
                                            <div class="h-px bg-gray-100 my-2"></div>
                                            <div class="flex justify-between"><span class="text-sm font-bold text-gray-700">Estimasi Total</span><span id="calc-total" class="text-lg font-extrabold text-gray-900">Rp 4.750.000</span></div>
                                        </div>
                                        <p class="text-[10px] text-gray-400 leading-relaxed">* Estimasi ini bersifat perkiraan. Harga final ditentukan setelah konsultasi dengan tim kami berdasarkan detail spesifikasi lengkap.</p>
                                    </div>
                                    <a href="{{ $baseUrl }}/#penerbitan-wizard" class="mt-4 inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">
                                        Daftar dengan Paket Ini
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>

        <script>
        let calcCover = 'softcover';
        let calcPrint = 'bw';

        function selectCover(type) {
            calcCover = type;
            document.getElementById('opt-softcover').className = type === 'softcover'
                ? 'cover-opt p-3 border-2 border-emerald-500 rounded-xl text-center text-xs font-bold text-emerald-700 bg-emerald-50'
                : 'cover-opt p-3 border-2 border-gray-200 rounded-xl text-center text-xs font-bold text-gray-500 bg-white';
            document.getElementById('opt-hardcover').className = type === 'hardcover'
                ? 'cover-opt p-3 border-2 border-emerald-500 rounded-xl text-center text-xs font-bold text-emerald-700 bg-emerald-50'
                : 'cover-opt p-3 border-2 border-gray-200 rounded-xl text-center text-xs font-bold text-gray-500 bg-white';
            calcHarga();
        }

        function selectPrint(type) {
            calcPrint = type;
            document.getElementById('opt-bw').className = type === 'bw'
                ? 'p-3 border-2 border-emerald-500 rounded-xl text-center text-xs font-bold text-emerald-700 bg-emerald-50 cursor-pointer'
                : 'p-3 border-2 border-gray-200 rounded-xl text-center text-xs font-bold text-gray-500 bg-white cursor-pointer';
            document.getElementById('opt-color').className = type === 'color'
                ? 'p-3 border-2 border-emerald-500 rounded-xl text-center text-xs font-bold text-emerald-700 bg-emerald-50 cursor-pointer'
                : 'p-3 border-2 border-gray-200 rounded-xl text-center text-xs font-bold text-gray-500 bg-white cursor-pointer';
            calcHarga();
        }

        function calcHarga() {
            const pages  = parseInt(document.getElementById('calc-pages').value);
            const copies = parseInt(document.getElementById('calc-copies').value);
            document.getElementById('pages-label').textContent  = pages + ' hal.';
            document.getElementById('copies-label').textContent = copies + ' eks.';

            // Base production cost
            let prod = 1500000 + (pages * 5000);
            // Print cost per copy
            const perPage = calcPrint === 'color' ? 500 : 150;
            let print = copies * pages * perPage;
            // Cover uplift
            const coverUp = calcCover === 'hardcover' ? 800000 : 0;
            print += coverUp * copies / 10;
            // ISBN
            const isbn = 500000;

            // Determine package
            let pkg = 'Indie Package';
            if (copies >= 25 && copies < 50) pkg = 'Standard Package';
            if (copies >= 50) pkg = 'Premium Package';

            const total = prod + print + isbn;
            const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

            document.getElementById('calc-prod').textContent   = fmt(prod);
            document.getElementById('calc-print').textContent  = fmt(print);
            document.getElementById('calc-isbn').textContent   = fmt(isbn);
            document.getElementById('calc-total').textContent  = fmt(total);
            document.getElementById('calc-package').innerHTML  = `<iconify-icon icon="fluent:star-16-filled" style="color:#fbbf24"></iconify-icon> ${pkg}`;
        }
        calcHarga();
        </script>


        <!-- FOOTER: Solid Green Banner with rich footer elements -->
        <footer class="mt-auto bg-emerald-900 text-emerald-100">
            <!-- Solid Emerald Top Banner -->
            <div class="bg-emerald-600 py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="text-xl sm:text-2xl font-bold text-white">Ingin menerbitkan buku karya ilmiah Anda sendiri?</h3>
                        <p class="text-emerald-50 mt-1 text-sm sm:text-base">Konsultasikan naskah Anda secara gratis dengan tim editor kami.</p>
                    </div>
                    <a href="#" class="px-6 py-3 bg-white text-emerald-800 font-bold rounded-xl shadow-md hover:bg-emerald-50 transition-all hover:scale-105">
                        Hubungi Kami Sekarang
                    </a>
                </div>
            </div>

            <!-- Main Footer Directory -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-extrabold text-lg">
                                U
                            </div>
                            <span class="text-lg font-bold text-white">UIC Press</span>
                        </div>
                        <p class="text-xs text-emerald-200/80 leading-relaxed">
                            Layanan penerbitan resmi terpercaya dengan dukungan standar penulisan berkualitas tinggi untuk melahirkan karya unggulan nasional.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Layanan Utama</h4>
                        <ul class="space-y-2.5 text-xs text-emerald-200/80">
                            <li><a href="#" class="hover:text-white transition-colors">Penerbitan Buku Akademis</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Pendaftaran ISBN & E-ISBN</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Penyuntingan & Penataan Letak</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Desain Grafis Cover Sampul</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Distribusi Toko Buku</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Informasi Konten</h4>
                        <ul class="space-y-2.5 text-xs text-emerald-200/80">
                            <li><a href="#" class="hover:text-white transition-colors">Panduan Penulisan Naskah</a></li>
                            <li><a href="{{ $baseUrl }}/index.php/layanan#proses-penerbitan" class="hover:text-white transition-colors">Alur Proses Penerbitan</a></li>

                            <li><a href="#" class="hover:text-white transition-colors">Katalog Buku Digital</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Biaya & Skema Royalti</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Alamat & Kontak</h4>
                        <ul class="space-y-3 text-xs text-emerald-200/80">
                            <li class="flex items-start gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-emerald-400 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                <span>Jl. Raya Pemuda I No.9, RT.8/RW.5, Rawamangun, Kec. Pulo Gadung, Kota Jakarta Timur, Jakarta 13220</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-emerald-400 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                                <span>ibnuchaldunpress@gmail.com</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-16 pt-8 border-t border-emerald-800/80 text-center text-xs text-emerald-300/60">
                    <p>&copy; 2026 UIC Press. Hak Cipta Dilindungi Undang-Undang.</p>
                </div>
            </div>
        </footer>

        <!-- DETIL BUKU MODAL (Gambar 4 Style) -->
        <div id="book-modal" class="fixed inset-0 z-[9999] bg-gray-950/65 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300 opacity-0 pointer-events-none" onclick="closeBookModalOutside(event)">
            <div class="bg-white rounded-3xl overflow-hidden shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto relative transform scale-95 transition-transform duration-300" id="modal-card">
                <!-- Close Button -->
                <button type="button" onclick="closeBookModal()" class="absolute top-6 right-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-900 flex items-center justify-center transition-all z-20 shadow-sm border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="p-6 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8">
                    <!-- Left: Book Cover preview + basic details -->
                    <div class="md:col-span-5 flex flex-col items-center">
                        <div id="modal-book-cover" class="w-52 aspect-[3/4] rounded-2xl shadow-xl flex flex-col justify-between p-6 text-white text-left select-none mb-6 relative overflow-hidden bg-gradient-to-br">
                            <!-- Spine border -->
                            <div class="absolute inset-y-0 left-0 w-2.5 bg-gradient-to-r from-black/15 via-transparent to-black/25"></div>
                            <span id="modal-tag" class="text-[9px] tracking-widest uppercase bg-white/20 px-2.5 py-0.5 rounded-full w-max z-10 font-bold"></span>
                            <h3 id="modal-cover-title" class="serif-title text-sm font-extrabold leading-tight z-10 line-clamp-4"></h3>
                            <span id="modal-cover-author" class="text-[10px] font-semibold opacity-90 z-10"></span>
                        </div>

                        <!-- Mini info table -->
                        <div class="w-full border border-gray-100 rounded-2xl p-4 bg-gray-50 space-y-2.5 text-xs text-gray-600">
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-400">Kategori</span>
                                <span id="modal-category" class="font-bold text-gray-900"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-400">ISBN</span>
                                <span id="modal-isbn" class="font-bold text-gray-900"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-400">Halaman</span>
                                <span id="modal-pages" class="font-bold text-gray-900"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-400">Ukuran</span>
                                <span id="modal-size" class="font-bold text-gray-900"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-400">Tahun Terbit</span>
                                <span id="modal-year" class="font-bold text-gray-900"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Title, authors, synopsis, related -->
                    <div class="md:col-span-7 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <h2 id="modal-title" class="text-2xl sm:text-3xl font-extrabold text-gray-950 tracking-tight leading-tight"></h2>
                            <div class="flex flex-col gap-1 text-sm text-gray-500">
                                <div><span class="font-semibold text-gray-700">Penulis:</span> <span id="modal-author" class="text-gray-900 font-medium"></span></div>
                                <div><span class="font-semibold text-gray-700">Editor:</span> <span id="modal-editor" class="text-gray-900 font-medium"></span></div>
                            </div>
                            
                            <hr class="border-gray-100">
                            
                            <div>
                                <h4 class="font-extrabold text-gray-900 text-xs tracking-wider uppercase mb-2">Sinopsis Buku</h4>
                                <p id="modal-synopsis" class="text-sm text-gray-600 leading-relaxed text-justify"></p>
                            </div>
                        </div>

                        <div class="pt-4 space-y-4">
                            <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                                <span id="modal-price" class="text-2xl font-bold text-emerald-600"></span>
                                <a href="https://wa.me/6281234567890?text=Halo%20UIC%20Press%2C%20saya%20tertarik%20untuk%20memesan%20buku%20berjudul%3A%20" id="modal-order-btn" target="_blank" class="px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition-all shadow-md shadow-emerald-600/20 flex items-center gap-2">
                                    <span>Pesan Buku</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>

                            <!-- Related Books (Gambar 4 "Produk Lainnya") -->
                            <div class="border-t border-gray-100 pt-6">
                                <h4 class="font-extrabold text-gray-900 text-xs tracking-wider uppercase mb-3">Produk Lainnya</h4>
                                <div id="modal-related" class="grid grid-cols-3 gap-3">
                                    <!-- Populated by JS -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // 1. Preloader logic
            window.addEventListener('load', () => {
                const preloaderShown = sessionStorage.getItem('preloader_shown');
                const delay = preloaderShown ? 0 : 1200;
                
                setTimeout(() => {
                    const preloader = document.getElementById('preloader');
                    if (preloader) {
                        preloader.classList.add('fade-out');
                    }
                    if (!preloaderShown) {
                        sessionStorage.setItem('preloader_shown', 'true');
                    }
                    
                    // Show promo popup if not dismissed before
                    setTimeout(() => {
                        const dismissed = sessionStorage.getItem('promo_dismissed');
                        if (!dismissed) {
                            const popup = document.getElementById('promo-popup');
                            const card = document.getElementById('promo-card');
                            if (popup && card) {
                                popup.classList.remove('opacity-0', 'pointer-events-none');
                                popup.classList.add('opacity-100', 'pointer-events-auto');
                                card.classList.remove('scale-90');
                                card.classList.add('scale-100');
                            }
                        }
                    }, preloaderShown ? 100 : 800);
                }, delay);
            });

            function closePromoPopup() {
                const popup = document.getElementById('promo-popup');
                const card = document.getElementById('promo-card');
                if (popup && card) {
                    popup.classList.remove('opacity-100', 'pointer-events-auto');
                    popup.classList.add('opacity-0', 'pointer-events-none');
                    card.classList.remove('scale-100');
                    card.classList.add('scale-90');
                }
                sessionStorage.setItem('promo_dismissed', 'true');
            }

            // Close promo pop-up when clicking outside
            const promoPopup = document.getElementById('promo-popup');
            if (promoPopup) {
                promoPopup.addEventListener('click', (e) => {
                    if (e.target === promoPopup) {
                        closePromoPopup();
                    }
                });
            }

            // 2. Mobile Menu toggle
            function toggleMobileMenu() {
                const menu = document.getElementById('mobile-menu');
                const backdrop = document.getElementById('mobile-backdrop');
                if (!menu || !backdrop) return;
                
                const isOpen = menu.classList.contains('translate-x-0');
                if (isOpen) {
                    menu.classList.remove('translate-x-0');
                    menu.classList.add('translate-x-full');
                    backdrop.classList.remove('opacity-100', 'pointer-events-auto');
                    backdrop.classList.add('opacity-0', 'pointer-events-none');
                } else {
                    menu.classList.remove('translate-x-full');
                    menu.classList.add('translate-x-0');
                    backdrop.classList.remove('opacity-0', 'pointer-events-none');
                    backdrop.classList.add('opacity-100', 'pointer-events-auto');
                }
            }

            // 3. Hero Carousel Slider logic
            const carousel = document.getElementById('hero-carousel');
            const dots = document.querySelectorAll('.carousel-dot');
            const prevBtn = document.getElementById('carousel-prev');
            const nextBtn = document.getElementById('carousel-next');
            let currentSlide = 0;
            const totalSlides = 4;
            let carouselInterval;

            function showSlide(index) {
                if (!carousel) return;
                if (index >= totalSlides) index = 0;
                if (index < 0) index = totalSlides - 1;
                currentSlide = index;
                carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // update dots
                dots.forEach((dot, idx) => {
                    if (idx === currentSlide) {
                        dot.classList.remove('bg-white/40');
                        dot.classList.add('bg-white', 'w-6');
                    } else {
                        dot.classList.remove('bg-white', 'w-6');
                        dot.classList.add('bg-white/40');
                    }
                });
            }

            function startAutoplay() {
                stopAutoplay();
                carouselInterval = setInterval(() => {
                    showSlide(currentSlide + 1);
                }, 5000);
            }

            function stopAutoplay() {
                if (carouselInterval) clearInterval(carouselInterval);
            }

            if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', () => {
                    showSlide(currentSlide - 1);
                    startAutoplay();
                });
                nextBtn.addEventListener('click', () => {
                    showSlide(currentSlide + 1);
                    startAutoplay();
                });
            }

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    showSlide(parseInt(dot.getAttribute('data-slide')));
                    startAutoplay();
                });
            });

            // Init slide and autoplay
            if (carousel) {
                showSlide(0);
                startAutoplay();
            }

            // 4. Scroll triggered animations (reveal-section)
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal-active');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal-section').forEach(section => {
                revealObserver.observe(section);
            });

            // 5. Interactive Book Details Modal database
            const BOOKS_DB = {
                "Kecerdasan Buatan di Pendidikan Tinggi": {
                    title: "Kecerdasan Buatan di Pendidikan Tinggi",
                    author: "Prof. Dr. Ir. Budi Santoso",
                    editor: "Dr. Hermawan Kartajaya",
                    isbn: "978-623-456-789-0",
                    pages: "284 Halaman",
                    size: "15.5 x 23 cm",
                    year: "2025",
                    category: "Pendidikan & Teknologi",
                    price: "Rp 85.000",
                    tag: "PROMO",
                    gradient: "from-indigo-700 to-blue-900",
                    synopsis: "Buku ini membahas secara mendalam integrasi sistem Kecerdasan Buatan (Artificial Intelligence) dalam kurikulum, pengajaran, dan administrasi perguruan tinggi. Menyoroti peluang transformatif serta tantangan etis yang dihadapi akademisi masa kini."
                },
                "Manajemen Bisnis Era Distrupsi": {
                    title: "Manajemen Bisnis Era Distrupsi Digital",
                    author: "Rahmat Wijaya, M.B.A.",
                    editor: "Sri Astuti, M.Si.",
                    isbn: "978-623-123-456-7",
                    pages: "310 Halaman",
                    size: "15 x 23 cm",
                    year: "2025",
                    category: "Bisnis & Manajemen",
                    price: "Rp 79.000",
                    tag: "PROMO",
                    gradient: "from-rose-700 to-amber-900",
                    synopsis: "Panduan strategis bagi para pelaku usaha, CEO, dan mahasiswa bisnis untuk menavigasi disrupsi teknologi digital. Memuat studi kasus lokal dan internasional tentang transformasi model bisnis tradisional menuju ekosistem digital."
                },
                "Teori & Praktek Kimia Analisis": {
                    title: "Teori & Praktek Kimia Analisis Organik",
                    author: "Dr. Sarah Fitriani, M.Sc.",
                    editor: "Prof. Dr. M. Ghozali",
                    isbn: "978-623-789-012-3",
                    pages: "420 Halaman",
                    size: "17 x 24 cm",
                    year: "2024",
                    category: "Sains & Kimia",
                    price: "Rp 105.000",
                    tag: "PROMO",
                    gradient: "from-emerald-700 to-cyan-900",
                    synopsis: "Buku teks komprehensif yang menjembatani konsep teoretis analisis kimia dengan praktik laboratorium nyata. Sangat direkomendasikan untuk mahasiswa program studi Kimia, Farmasi, dan Teknik Kimia."
                },
                "Pengantar Sosiologi Kebudayaan": {
                    title: "Pengantar Sosiologi Kebudayaan Modern",
                    author: "Prof. H. Ahmad Dahlan",
                    editor: "Dr. Luthfi Hakim",
                    isbn: "978-623-999-888-7",
                    pages: "256 Halaman",
                    size: "14.5 x 21 cm",
                    year: "2025",
                    category: "Sosial & Budaya",
                    price: "Rp 65.000",
                    tag: "PROMO",
                    gradient: "from-violet-700 to-indigo-900",
                    synopsis: "Menelaah pola interaksi sosial masyarakat modern dan bagaimana kebudayaan populer memengaruhi identitas sosial, gaya hidup, serta nilai-nilai tradisional dalam era globalisasi."
                },
                "Perkembangan Hukum Bisnis": {
                    title: "Perkembangan Hukum Bisnis Internasional",
                    author: "Aulia Rahman, S.H., LL.M.",
                    editor: "Farah Diana, S.H., M.H.",
                    isbn: "978-623-333-222-1",
                    pages: "340 Halaman",
                    size: "15 x 23 cm",
                    year: "2024",
                    category: "Hukum & Legalitas",
                    price: "Rp 90.000",
                    tag: "PROMO",
                    gradient: "from-fuchsia-700 to-purple-900",
                    synopsis: "Buku referensi lengkap mengenai dinamika regulasi perdagangan lintas batas, hukum korporasi multinasional, serta penyelesaian sengketa bisnis internasional di bawah naungan WTO."
                },
                "Pengantar Komputasi Awan": {
                    title: "Pengantar Komputasi Awan untuk Pemula",
                    author: "Dian K., M.T.",
                    editor: "Arif Hidayat, M.Kom.",
                    isbn: "978-623-555-444-3",
                    pages: "198 Halaman",
                    size: "15.5 x 23 cm",
                    year: "2026",
                    category: "Teknologi & Informasi",
                    price: "Segera Hadir",
                    tag: "SOON",
                    gradient: "from-slate-600 to-slate-800",
                    synopsis: "Panduan dasar untuk memahami infrastruktur Cloud Computing (AWS, GCP, Azure), virtualisasi, kontainerisasi, dan arsitektur serverless bagi pemula dan mahasiswa IT."
                },
                "Ekonomi Makro: Kebijakan Fiskal": {
                    title: "Ekonomi Makro: Kebijakan fiskal & Moneter",
                    author: "Prof. Dr. Sri Mulyono",
                    editor: "Dr. Perry Warjiyo",
                    isbn: "978-623-111-000-9",
                    pages: "390 Halaman",
                    size: "16 x 24 cm",
                    year: "2026",
                    category: "Ekonomi & Moneter",
                    price: "Segera Hadir",
                    tag: "SOON",
                    gradient: "from-amber-700 to-orange-900",
                    synopsis: "Analisis mendalam mengenai kebijakan fiskal negara dan peran bank sentral dalam mengendalikan inflasi, memacu pertumbuhan ekonomi, dan menghadapi ancaman resesi global."
                },
                "Ekologi dan Konservasi Hutan": {
                    title: "Ekologi dan Konservasi Hutan Tropis",
                    author: "Ir. Haryanto, M.Si.",
                    editor: "Dr. Emil Salim",
                    isbn: "978-623-666-555-4",
                    pages: "312 Halaman",
                    size: "15 x 23 cm",
                    year: "2026",
                    category: "Lingkungan & Ekologi",
                    price: "Segera Hadir",
                    tag: "SOON",
                    gradient: "from-green-700 to-emerald-950",
                    synopsis: "Membahas keseimbangan ekosistem hutan hujan tropis Indonesia, keanekaragaman hayati, ancaman deforestasi, serta strategi restorasi berbasis kearifan lokal."
                },
                "Arsitektur Perangkat Lunak": {
                    title: "Arsitektur Rekayasa Perangkat Lunak Skala Besar",
                    author: "Gunawan Wibisono, Ph.D.",
                    editor: "Rian Ferdinand, M.Sc.",
                    isbn: "978-623-777-111-0",
                    pages: "510 Halaman",
                    size: "17 x 24 cm",
                    year: "2026",
                    category: "Teknologi & Informasi",
                    price: "Pre-Order",
                    tag: "PRE-ORDER",
                    gradient: "from-blue-600 to-indigo-950",
                    synopsis: "Buku panduan bagi tech lead dan senior engineer untuk mendesain sistem berskala mikro (microservices), penanganan konkurensi tingkat tinggi, serta orkestrasi container menggunakan Kubernetes."
                },
                "Filsafat Pendidikan Pancasila": {
                    title: "Filsafat Pendidikan Pancasila & Kewarganegaraan",
                    author: "Dr. M. Sukarno",
                    editor: "Prof. Dr. Mahfud MD",
                    isbn: "978-623-888-222-3",
                    pages: "290 Halaman",
                    size: "15 x 23 cm",
                    year: "2026",
                    category: "Sosial & Politik",
                    price: "Segera Hadir",
                    tag: "SOON",
                    gradient: "from-pink-700 to-red-900",
                    synopsis: "Menelusuri akar filosofis Pancasila sebagai pedoman hidup berbangsa dan bagaimana nilainya diintegrasikan ke dalam sistem pendidikan karakter nasional masa kini."
                },
                "Algoritma & Struktur Data": {
                    title: "Algoritma & Struktur Data Dengan Python",
                    author: "Rudi Hermawan, S.Kom., M.T.",
                    editor: "Dr. Onno W. Purbo",
                    isbn: "978-623-000-111-2",
                    pages: "320 Halaman",
                    size: "15.5 x 23 cm",
                    year: "2026",
                    category: "Teknologi & Informasi",
                    price: "Rp 110.000",
                    tag: "BARU",
                    gradient: "from-indigo-800 to-indigo-950",
                    synopsis: "Buku pegangan wajib mahasiswa ilmu komputer yang mengajarkan dasar pemecahan masalah algoritmis, struktur data dinamis (linked list, tree, graph) dengan implementasi bahasa Python secara interaktif."
                },
                "Konservasi Lingkungan Pesisir": {
                    title: "Konservasi Lingkungan Kawasan Pesisir",
                    author: "Dr. Ir. Fitria Handayani",
                    editor: "Dr. Susi Pudjiastuti",
                    isbn: "978-623-222-333-4",
                    pages: "275 Halaman",
                    size: "15 x 23 cm",
                    year: "2026",
                    category: "Lingkungan & Ekologi",
                    price: "Rp 125.000",
                    tag: "BARU",
                    gradient: "from-emerald-800 to-teal-950",
                    synopsis: "Memaparkan kondisi ekologis wilayah pesisir Indonesia, dampak perubahan iklim terhadap ekosistem mangrove dan terumbu karang, serta pemulihan berbasis partisipasi nelayan lokal."
                },
                "Antropologi Masyarakat Digital": {
                    title: "Antropologi Masyarakat Digital & Modernitas",
                    author: "Lilik Prasetyo, M.A.",
                    editor: "Dr. Selo Soemardjan",
                    isbn: "978-623-444-555-6",
                    pages: "248 Halaman",
                    size: "14.5 x 21 cm",
                    year: "2026",
                    category: "Sosial & Budaya",
                    price: "Rp 98.000",
                    tag: "BARU",
                    gradient: "from-violet-800 to-fuchsia-950",
                    synopsis: "Sebuah kajian antropologis mengenai pergeseran budaya komunikasi, terbentuknya komunitas virtual, fenomena FOMO, serta pencarian eksistensi manusia di era jagat maya."
                },
                "Dasar Keamanan Siber": {
                    title: "Dasar-Dasar Keamanan Siber Bagi Organisasi",
                    author: "Agus Setiawan, M.T.I.",
                    editor: "Budi Rahardjo, Ph.D.",
                    isbn: "978-623-666-777-8",
                    pages: "280 Halaman",
                    size: "15.5 x 23 cm",
                    year: "2026",
                    category: "Teknologi & Informasi",
                    price: "Rp 115.000",
                    tag: "BARU",
                    gradient: "from-cyan-800 to-blue-950",
                    synopsis: "Membahas konsep pertahanan siber dasar (firewall, enkripsi, deteksi intrusi, social engineering) yang dirancang khusus untuk melindungi aset informasi perusahaan atau instansi."
                },
                "Teori Hukum Tata Negara": {
                    title: "Teori Hukum Tata Negara Pasca Reformasi",
                    author: "Dr. Herri Hermawan, S.H.",
                    editor: "Prof. Dr. Jimly Asshiddiqie",
                    isbn: "978-623-888-999-0",
                    pages: "365 Halaman",
                    size: "16 x 24 cm",
                    year: "2026",
                    category: "Hukum & Legalitas",
                    price: "Rp 140.000",
                    tag: "BARU",
                    gradient: "from-yellow-700 to-amber-950",
                    synopsis: "Menganalisis pergeseran kewenangan lembaga negara, amandemen UUD 1945, serta implikasi yuridis keputusan Mahkamah Konstitusi terhadap tatanan demokrasi nasional pasca reformasi."
                }
            };

            function findBookKeyByTitle(title) {
                for (let key in BOOKS_DB) {
                    if (title.toLowerCase().includes(key.toLowerCase()) || key.toLowerCase().includes(title.toLowerCase())) {
                        return key;
                    }
                }
                return Object.keys(BOOKS_DB)[0];
            }

            function openBookModalByTitle(title) {
                const key = findBookKeyByTitle(title);
                const book = BOOKS_DB[key];
                if (!book) return;

                // Populate modal
                document.getElementById('modal-cover-title').textContent = book.title;
                document.getElementById('modal-cover-author').textContent = book.author;
                document.getElementById('modal-tag').textContent = book.tag;
                
                // Set cover gradient class dynamically
                const cover = document.getElementById('modal-book-cover');
                if (cover) {
                    cover.className = `w-52 aspect-[3/4] rounded-2xl shadow-xl flex flex-col justify-between p-6 text-white text-left select-none mb-6 relative overflow-hidden bg-gradient-to-br ${book.gradient}`;
                }

                document.getElementById('modal-title').textContent = book.title;
                document.getElementById('modal-author').textContent = book.author;
                document.getElementById('modal-editor').textContent = book.editor;
                document.getElementById('modal-isbn').textContent = book.isbn;
                document.getElementById('modal-pages').textContent = book.pages;
                document.getElementById('modal-size').textContent = book.size;
                document.getElementById('modal-year').textContent = book.year;
                document.getElementById('modal-category').textContent = book.category;
                document.getElementById('modal-synopsis').textContent = book.synopsis;
                document.getElementById('modal-price').textContent = book.price;
                
                // WhatsApp Order URL
                const waBtn = document.getElementById('modal-order-btn');
                if (waBtn) {
                    waBtn.href = `https://wa.me/6281234567890?text=Halo%20UIC%20Press%2C%20saya%20tertarik%20untuk%20memesan%20buku%20berjudul%3A%20${encodeURIComponent(book.title)}%20(${book.isbn})`;
                }

                // Related Products
                const relatedContainer = document.getElementById('modal-related');
                if (relatedContainer) {
                    relatedContainer.innerHTML = '';
                    
                    // Get 3 random other books
                    const allKeys = Object.keys(BOOKS_DB);
                    const filteredKeys = allKeys.filter(k => k !== key);
                    const shuffled = filteredKeys.sort(() => 0.5 - Math.random());
                    const selected = shuffled.slice(0, 3);

                    selected.forEach(k => {
                        const rel = BOOKS_DB[k];
                        const div = document.createElement('div');
                        div.className = `bg-gray-50 border border-gray-100 hover:border-emerald-500 rounded-xl p-2 cursor-pointer transition-all hover:shadow text-left`;
                        div.onclick = (e) => {
                            e.stopPropagation();
                            openBookModalByTitle(rel.title);
                        };
                        div.innerHTML = `
                            <div class="aspect-[3/4] rounded bg-gradient-to-br ${rel.gradient} p-2 text-white flex flex-col justify-between select-none mb-1.5 shadow-sm">
                                <span class="text-[6px] tracking-wider uppercase bg-white/20 px-1 py-0.5 rounded-full w-max">${rel.tag}</span>
                                <span class="text-[8px] font-bold line-clamp-2 serif-title leading-tight">${rel.title}</span>
                                <span class="text-[6px] opacity-80 truncate">${rel.author}</span>
                            </div>
                            <p class="text-[9px] font-bold text-gray-900 line-clamp-1">${rel.title}</p>
                        `;
                        relatedContainer.appendChild(div);
                    });
                }

                // Show modal
                const modal = document.getElementById('book-modal');
                const card = document.getElementById('modal-card');
                if (modal && card) {
                    modal.classList.remove('opacity-0', 'pointer-events-none');
                    modal.classList.add('opacity-100', 'pointer-events-auto');
                    card.classList.remove('scale-95');
                    card.classList.add('scale-100');
                }
            }

            function closeBookModal() {
                const modal = document.getElementById('book-modal');
                const card = document.getElementById('modal-card');
                if (modal && card) {
                    modal.classList.remove('opacity-100', 'pointer-events-auto');
                    modal.classList.add('opacity-0', 'pointer-events-none');
                    card.classList.remove('scale-100');
                    card.classList.add('scale-95');
                }
            }

            function closeBookModalOutside(e) {
                const modal = document.getElementById('book-modal');
                if (e.target === modal) {
                    closeBookModal();
                }
            }

            // Wire up click event for all book cards dynamically!
            document.querySelectorAll('.book-card').forEach(card => {
                card.addEventListener('click', (e) => {
                    if (e.target.closest('button')) return;
                    
                    const titleEl = card.querySelector('h3') || card.querySelector('h4');
                    if (titleEl) {
                        const titleText = titleEl.textContent.trim();
                        openBookModalByTitle(titleText);
                    }
                });
            });

            // ==========================================
            // INTERACTIVE PUBLISHING WIZARD FUNCTIONS
            // ==========================================
            
            // State for dynamic invoice pricing
            const PRICING_MAP = {
                nonfiksi: {
                    ebook: 575000,
                    '5': 850000,
                    '10': 1075000,
                    '50': 3850000
                },
                fiksi: {
                    ebook: 575000,
                    '5': 850000,
                    '10': 1075000,
                    '50': 3850000
                },
                kti: {
                    ebook: 675000,
                    '5': 950000,
                    '10': 1175000,
                    '50': 3950000
                }
            };

            function countWords() {
                const textarea = document.getElementById('penulis-biografi');
                const countSpan = document.getElementById('biografi-count');
                if (!textarea || !countSpan) return;
                
                const text = textarea.value.trim();
                const wordCount = text === "" ? 0 : text.split(/\s+/).length;
                countSpan.textContent = `${wordCount} kata`;
                
                if (wordCount >= 100 && wordCount <= 150) {
                    countSpan.className = "text-[10px] text-emerald-600 font-bold";
                } else if (wordCount > 150) {
                    countSpan.className = "text-[10px] text-amber-500 font-semibold";
                } else {
                    countSpan.className = "text-[10px] text-gray-400 font-semibold";
                }
            }

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(number);
            }

            function getSelectedRadioValue(name) {
                const checkedRadio = document.querySelector(`input[name="${name}"]:checked`);
                return checkedRadio ? checkedRadio.value : null;
            }

            function calculatePrice() {
                const kategori = getSelectedRadioValue('kategori-buku');
                if (!kategori) return;

                // Update visual price labels on selection screen
                const prices = PRICING_MAP[kategori];
                document.getElementById('price-ebook').textContent = formatRupiah(prices.ebook);
                document.getElementById('price-5').textContent = formatRupiah(prices['5']);
                document.getElementById('price-10').textContent = formatRupiah(prices['10']);
                document.getElementById('price-50').textContent = formatRupiah(prices['50']);

                // Calculate current total based on selected package
                const cetakVal = getSelectedRadioValue('jumlah-cetak');
                const total = prices[cetakVal];

                // Update Invoice Elements
                const nama = document.getElementById('penulis-nama').value || '-';
                const kontak = document.getElementById('penulis-kontak').value || '-';
                const email = document.getElementById('penulis-email').value || '-';
                const judul = document.getElementById('buku-judul').value || '-';
                const formatDoc = document.getElementById('buku-format').value || '-';

                const specUkuran = document.getElementById('spec-ukuran').value;
                const specKertas = document.getElementById('spec-kertas').value;
                const specCetak = document.getElementById('spec-cetak').value;
                const specCover = document.getElementById('spec-cover').value;

                document.getElementById('inv-penulis-nama').textContent = nama;
                document.getElementById('inv-penulis-kontak').textContent = kontak;
                document.getElementById('inv-penulis-email').textContent = email;
                document.getElementById('inv-buku-judul').textContent = judul;
                
                let katText = "Buku Non-Fiksi";
                if (kategori === 'fiksi') katText = "Buku Fiksi";
                if (kategori === 'kti') katText = "Konversi Karya Tulis Ilmiah (KTI)";
                
                document.getElementById('inv-buku-kategori').textContent = katText;
                document.getElementById('inv-buku-format').textContent = formatDoc;

                document.getElementById('inv-spec-ukuran').textContent = specUkuran;
                document.getElementById('inv-spec-kertas').textContent = specKertas;
                document.getElementById('inv-spec-cetak').textContent = specCetak;
                document.getElementById('inv-spec-cover').textContent = specCover;

                let paketLabel = "E-Book";
                if (cetakVal !== 'ebook') paketLabel = `${cetakVal} Eks`;

                document.getElementById('inv-paket-label').textContent = paketLabel;
                document.getElementById('inv-paket-harga').textContent = formatRupiah(total);
                
                // Set final total label
                const allTotals = document.querySelectorAll('#inv-total-tagihan');
                allTotals.forEach(el => {
                    el.textContent = formatRupiah(total);
                });

                // Generate persistent Invoice Number if not already done
                const invoiceNoEl = document.getElementById('invoice-no');
                if (invoiceNoEl && (invoiceNoEl.textContent.includes('XXXX') || invoiceNoEl.textContent === "")) {
                    const rand = Math.floor(1000 + Math.random() * 9000);
                    invoiceNoEl.textContent = `#INV-UIC-2026-${rand}`;
                }
            }

            function nextStep(stepNum) {
                // Form validation check before proceeding
                if (stepNum > 1) {
                    const activeStepContainer = document.getElementById(`wizard-step-${stepNum - 1}`);
                    const requiredInputs = activeStepContainer ? activeStepContainer.querySelectorAll('input[required], textarea[required]') : [];
                    let isValid = true;
                    
                    requiredInputs.forEach(input => {
                        if (!input.value.trim() || (input.type === 'file' && input.files.length === 0)) {
                            input.classList.add('border-red-500', 'bg-red-50/20');
                            isValid = false;
                        } else {
                            input.classList.remove('border-red-500', 'bg-red-50/20');
                        }
                    });

                    if (!isValid) {
                        alert('Mohon lengkapi semua isian bertanda bintang (*) sebelum melanjutkan.');
                        return;
                    }
                }

                // If moving to invoice step, run calculation first
                if (stepNum === 3) {
                    calculatePrice();
                }

                // Hide all steps
                [1,2,3].forEach(i => {
                    const el = document.getElementById(`wizard-step-${i}`);
                    if (el) el.classList.add('hidden');
                });

                // Show target step
                const target = document.getElementById(`wizard-step-${stepNum}`);
                if (target) target.classList.remove('hidden');

                // Step labels
                const stepLabels = {
                    1: 'Langkah 1 dari 4 — Profil & Naskah',
                    2: 'Langkah 2 dari 4 — Spesifikasi Cetak',
                    3: 'Langkah 3 dari 4 — Invoice & Pembayaran',
                    4: 'Langkah 4 dari 4 — Konfirmasi Pesanan',
                };

                // Update label text
                const labelEl = document.getElementById('wizard-step-label');
                if (labelEl) labelEl.textContent = stepLabels[stepNum] || '';

                // Update Indicators (4 steps)
                const totalSteps = 4;
                for (let i = 1; i <= totalSteps; i++) {
                    const indicator = document.getElementById(`step-indicator-${i}`);
                    if (!indicator) continue;
                    const spanLabel = indicator.nextElementSibling;
                    
                    if (i === stepNum) {
                        indicator.className = "w-10 h-10 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center shadow-lg shadow-emerald-600/20 border-4 border-white transition-all duration-300";
                        if (spanLabel) spanLabel.className = "text-[10px] font-bold mt-2 text-emerald-700 text-center";
                    } else if (i < stepNum) {
                        indicator.className = "w-10 h-10 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center shadow-sm border-4 border-white transition-all duration-300";
                        if (spanLabel) spanLabel.className = "text-[10px] font-semibold mt-2 text-gray-500 text-center";
                    } else {
                        indicator.className = "w-10 h-10 rounded-full bg-white text-gray-400 font-bold flex items-center justify-center shadow-sm border-4 border-white transition-all duration-300";
                        if (spanLabel) spanLabel.className = "text-[10px] font-semibold mt-2 text-gray-400 text-center";
                    }
                }

                // Update Progress bar width (4 steps: 0%, 33%, 67%, 100%)
                const progressBar = document.getElementById('wizard-progress-bar');
                if (progressBar) {
                    const widths = {1: '0%', 2: '33%', 3: '67%', 4: '100%'};
                    progressBar.style.width = widths[stepNum] || '0%';
                }

                // Smooth scroll to wizard top container
                document.getElementById('penerbitan-wizard').scrollIntoView({ behavior: 'smooth' });
            }

            function processPaymentSim() {
                const btn = event.currentTarget || document.querySelector('#payment-simulator button');
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Memproses Pembayaran...
                `;

                setTimeout(async () => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;

                    // Hide simulator box
                    document.getElementById('payment-simulator').style.display = 'none';

                    // Show LUNAS stamp with animation
                    const stamp = document.getElementById('lunas-stamp');
                    if (stamp) {
                        stamp.classList.remove('opacity-0', 'scale-150');
                        stamp.classList.add('opacity-100', 'scale-100');
                    }

                    // Show actual submit & PDF action buttons
                    document.getElementById('paid-action-buttons').classList.remove('hidden');
                    document.getElementById('btn-submit-wizard').style.display = 'none';

                    // ── Kirim data ke Admin Panel ──
                    try {
                        const orderData = {
                            invoice_no: document.getElementById('invoice-no')?.textContent?.trim() || '',
                            nama:       document.getElementById('inv-penulis-nama')?.textContent?.trim() || '',
                            kontak:     document.getElementById('inv-penulis-kontak')?.textContent?.trim() || '',
                            email:      document.getElementById('inv-penulis-email')?.textContent?.trim() || '',
                            judul:      document.getElementById('inv-buku-judul')?.textContent?.trim() || '',
                            kategori:   document.getElementById('inv-buku-kategori')?.textContent?.trim() || '',
                            format:     document.getElementById('inv-buku-format')?.textContent?.trim() || '',
                            ukuran:     document.querySelector('[id*="inv-ukuran"]')?.textContent?.trim() || '',
                            kertas:     document.querySelector('[id*="inv-kertas"]')?.textContent?.trim() || '',
                            cetak:      document.querySelector('[id*="inv-cetak"]')?.textContent?.trim() || '',
                            cover:      document.querySelector('[id*="inv-cover"]')?.textContent?.trim() || '',
                            paket:      document.getElementById('inv-paket')?.textContent?.trim() || '',
                            total:      document.getElementById('inv-total')?.textContent?.trim() || '',
                            metode:     document.getElementById('selected-payment-method-name')?.textContent?.trim() || 'Transfer Bank',
                            tanggal:    new Date().toISOString().split('T')[0],
                            status:     'LUNAS',
                        };
                        await fetch('/index.php/admin/orders/store', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: JSON.stringify(orderData),
                        });
                    } catch(e) { console.warn('Order sync failed:', e); }

                    // Redirect to confirmation page
                    const inv   = document.getElementById('invoice-no')?.textContent?.trim() || '';
                    const nama  = document.getElementById('inv-penulis-nama')?.textContent?.trim() || '';
                    const judul = document.getElementById('inv-buku-judul')?.textContent?.trim() || '';
                    const paket = document.getElementById('inv-paket')?.textContent?.trim() || '';
                    const total = document.getElementById('inv-total')?.textContent?.trim() || '';
                    const baseUrl = '{{ $baseUrl }}';
                    const params = new URLSearchParams({ invoice: inv, nama, judul, paket, total });
                    window.location.href = `${baseUrl}/index.php/konfirmasi?${params.toString()}`;
                }, 1500);
            }

            function printInvoice() {
                window.print();
            }


            function submitPengajuan() {
                const invoiceNo = document.getElementById('invoice-no').textContent;
                const nama = document.getElementById('penulis-nama').value;
                const kontak = document.getElementById('penulis-kontak').value;
                const email = document.getElementById('penulis-email').value;
                const rekening = document.getElementById('penulis-rekening').value;
                const biografi = document.getElementById('penulis-biografi').value;
                
                const judul = document.getElementById('buku-judul').value;
                const formatDoc = document.getElementById('buku-format').value;
                const sinopsis = document.getElementById('buku-sinopsis').value;

                const checkPersembahan = document.getElementById('check-persembahan').checked ? '✓ Siap' : '✗ Belum';
                const checkDaftarisi = document.getElementById('check-daftarisi').checked ? '✓ Siap' : '✗ Belum';
                
                const checkKeaslian = document.getElementById('check-keaslian').checked ? '✓ Lengkap (Meterai 10rb)' : '✗ Belum Lengkap';
                const checkKtp = document.getElementById('check-ktp').checked ? '✓ Lengkap' : '✗ Belum Lengkap';
                const checkImprint = document.getElementById('check-imprint').checked ? '✓ Lengkap' : '✗ Belum Lengkap';
                const checkPerpusnas = document.getElementById('check-perpusnas').checked ? '✓ Lengkap' : '✗ Belum Lengkap';

                const kategori = getSelectedRadioValue('kategori-buku');
                let katText = "Buku Non-Fiksi";
                if (kategori === 'fiksi') katText = "Buku Fiksi";
                if (kategori === 'kti') katText = "Konversi KTI";

                const cetakVal = getSelectedRadioValue('jumlah-cetak');
                let paketLabel = "E-Book";
                if (cetakVal !== 'ebook') paketLabel = `${cetakVal} Eks`;

                const specUkuran = document.getElementById('spec-ukuran').value;
                const specKertas = document.getElementById('spec-kertas').value;
                const specCetak = document.getElementById('spec-cetak').value;
                const specCover = document.getElementById('spec-cover').value;
                const totalHarga = document.querySelector('#inv-total-tagihan').textContent;

                const text = `Halo UIC Press, saya ingin mengirimkan berkas pengajuan penerbitan buku mandiri dengan rincian berikut:

*${invoiceNo}*
----------------------------------------
*PROFIL PENULIS*
- Nama Pena/Asli: ${nama}
- Kontak WA: ${kontak}
- Email: ${email}
- Rekening Transfer: ${rekening}
- Biografi Penulis: ${biografi}

*NASKAH & SPESIFIKASI BUKU*
- Judul Buku: ${judul}
- Kategori Buku: ${katText}
- Format Naskah: ${formatDoc}
- Sinopsis Ringkas: ${sinopsis}
- Paket Cetak: ${paketLabel}
- Ukuran Buku: ${specUkuran}
- Jenis Kertas Isi: ${specKertas}
- Jenis Cetak Isi: ${specCetak}
- Cover & Laminasi: ${specCover}

*KELENGKAPAN DOKUMEN & SYARAT*
- Teks Sambutan/Kata Pengantar: ${checkPersembahan}
- Struktur Daftar Isi: ${checkDaftarisi}
- Surat Keaslian Karya: ${checkKeaslian}
- Salinan KTP Penulis: ${checkKtp}
- Halaman Judul & Hak Cipta: ${checkImprint}
- File Sinopsis Terpisah: ${checkPerpusnas}

*TOTAL ESTIMASI TAGIHAN*
- *${totalHarga}*
----------------------------------------
Mohon untuk dikonfirmasi dan diproses naskah saya. Terima kasih!`;

                const whatsappUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(text)}`;
                window.open(whatsappUrl, '_blank');
            }
        </script>
    </body>
</html>
