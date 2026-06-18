<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Layanan | UIC Press</title>
        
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

            /* Flowing Path SVG Animation */
            @keyframes flow {
                to {
                    stroke-dashoffset: -20;
                }
            }
            @keyframes flow-reverse {
                to {
                    stroke-dashoffset: 20;
                }
            }
            .flowing-path {
                stroke-dasharray: 6, 4;
                animation: flow 1s linear infinite;
            }
            .flowing-path-reverse {
                stroke-dasharray: 6, 4;
                animation: flow-reverse 1s linear infinite;
            }

            /* Cute playful wiggle shake animation for step nodes on hover */
            @keyframes cute-shake {
                0%, 100% { transform: rotate(0deg) scale(1.1); }
                25% { transform: rotate(-8deg) scale(1.1); }
                75% { transform: rotate(8deg) scale(1.1); }
            }
            .step-node:hover {
                animation: cute-shake 0.5s ease-in-out infinite;
                z-index: 40;
            }

            /* Scroll Reveal Step Animation */
            .reveal-step {
                opacity: 0;
                transform: scale(0.7) translateY(40px);
                transition: opacity 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
                transition-delay: var(--reveal-delay, 0ms);
            }
            .reveal-step.reveal-active {
                opacity: 1;
                transform: scale(1) translateY(0);
            }

            /* Scroll Reveal Card Animation */
            .reveal-card {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
                transition: opacity 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
                transition-delay: var(--reveal-delay, 0ms);
            }
            .reveal-card.reveal-active {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            /* Mascot Runner Animation */
            .mascot-runner {
                offset-path: path('M 210 40 L 853 40 C 973 40, 973 344, 853 344 L 210 344 C 50 344, 50 40, 210 40 Z');
                offset-rotate: auto 90deg;
                animation: travel-loop 12s linear infinite;
                transform-origin: center;
            }
            @keyframes travel-loop {
                0% { offset-distance: 0%; }
                100% { offset-distance: 100%; }
            }

            /* Mascot wiggle bounce */
            .mascot-bounce {
                animation: mascot-wiggle 1.5s ease-in-out infinite alternate;
            }
            @keyframes mascot-wiggle {
                0% {
                    transform: translateY(-4px) rotate(-10deg) scale(1);
                }
                100% {
                    transform: translateY(4px) rotate(10deg) scale(1.2);
                }
            }

            /* Step node active glow state */
            .step-node.active-glow {
                transform: scale(1.35) rotate(5deg) !important;
                box-shadow: 0 0 25px 8px rgba(16, 185, 129, 0.7) !important;
                background-color: #10B981 !important;
                z-index: 50 !important;
            }

            /* Capsule Search Customizations */
            .search-capsule {
                background: white;
                box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.15);
                border: 1.5px solid rgba(16, 185, 129, 0.15);
            }

            /* Animated Roadmap Flow */
            .timeline-flow-line {
                background: linear-gradient(to bottom, transparent, #059669, #34d399, #059669, transparent);
                background-size: 100% 300px;
                animation: flowStream 4s linear infinite;
            }
            @keyframes flowStream {
                0% { background-position: 0 -300px; }
                100% { background-position: 0 300px; }
            }

            /* Milestone circle - base */
            .step-circle {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 64px;
                height: 64px;
                border-radius: 9999px;
                background: linear-gradient(135deg, #059669, #34d399);
                color: white;
                font-size: 14px;
                font-weight: 900;
                z-index: 20;
                flex-shrink: 0;
                animation: circlePop 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
            }
            @keyframes circlePop {
                from { transform: scale(0.4); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }

            /* Outer pulse ring 1 */
            .step-circle::before {
                content: '';
                position: absolute;
                inset: -8px;
                border-radius: 9999px;
                border: 2px solid rgba(16,185,129,0.35);
                animation: ringPulse 2.2s ease-out infinite;
            }
            /* Outer pulse ring 2 */
            .step-circle::after {
                content: '';
                position: absolute;
                inset: -18px;
                border-radius: 9999px;
                border: 1.5px solid rgba(16,185,129,0.18);
                animation: ringPulse 2.2s ease-out 0.6s infinite;
            }
            @keyframes ringPulse {
                0%   { transform: scale(0.85); opacity: 0.8; }
                70%  { transform: scale(1.15); opacity: 0; }
                100% { transform: scale(1.15); opacity: 0; }
            }

            /* Orbiting dot decoration */
            .step-circle-wrap {
                position: relative;
                width: 64px;
                height: 64px;
            }
            .orbit-dot {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 8px;
                height: 8px;
                margin: -4px 0 0 -4px;
                border-radius: 9999px;
                background: #34d399;
                transform-origin: 0 0;
            }
            .orbit-dot-1 {
                animation: orbitCircle 3s linear infinite;
            }
            .orbit-dot-2 {
                animation: orbitCircle 3s linear 1.5s infinite;
                background: #6ee7b7;
                width: 6px; height: 6px;
                margin: -3px 0 0 -3px;
            }
            @keyframes orbitCircle {
                0%   { transform: rotate(0deg)   translateX(38px) scale(1); }
                50%  { transform: rotate(180deg) translateX(38px) scale(0.6); }
                100% { transform: rotate(360deg) translateX(38px) scale(1); }
            }

            /* Glow shadow on circles */
            .step-circle {
                box-shadow: 0 0 0 4px rgba(52,211,153,0.25), 0 8px 24px rgba(5,150,105,0.35);
            }
        </style>
    </head>
    <body class="bg-[#FCFDFD] text-gray-800 min-h-screen flex flex-col antialiased">
        @php $baseUrl = str_replace('/index.php', '', url('/')); @endphp
        <!-- HEADER / NAVIGATION -->
        <header class="sticky top-0 z-[100] bg-white/85 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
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
                        <a href="{{ $baseUrl }}" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Beranda</a>
                        <a href="{{ $baseUrl }}/index.php/tentang-kami" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Tentang Kami</a>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-[15px] font-bold text-emerald-600 transition-colors duration-200 relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Layanan</a>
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

                    <!-- Mobile Hamburger Button -->
                    <div class="flex items-center md:hidden">
                        <button type="button" onclick="toggleMobileMenu()" class="p-2.5 rounded-xl text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>

                </div>
            </div>
        </header>

        <!-- MOBILE NAV OVERLAY BACKDROP -->
        <div id="mobile-backdrop" class="fixed inset-0 z-[1000] bg-gray-950/40 opacity-0 pointer-events-none transition-opacity duration-300" onclick="toggleMobileMenu()"></div>

        <!-- MOBILE SLIDE-OVER NAVIGATION PANEL -->
        <div id="mobile-menu" class="fixed top-0 right-0 bottom-0 w-80 z-[1001] bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col p-6">
            <div class="flex items-center justify-between pb-6 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-extrabold text-base">U</div>
                    <span class="font-extrabold text-sm text-gray-900">Menu Navigasi</span>
                </div>
                <button type="button" onclick="toggleMobileMenu()" class="p-2 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <nav class="flex flex-col gap-5 py-8 text-base font-semibold text-gray-700">
                <a href="{{ $baseUrl }}" class="hover:text-emerald-600 transition-colors">Beranda</a>
                <a href="{{ $baseUrl }}/index.php/tentang-kami" class="hover:text-emerald-600 transition-colors">Tentang Kami</a>
                <a href="{{ $baseUrl }}/index.php/layanan" class="hover:text-emerald-600 transition-colors font-bold text-emerald-600">Layanan</a>
                <a href="{{ $baseUrl }}/index.php/panduan" class="hover:text-emerald-600 transition-colors">Panduan</a>
                <a href="{{ $baseUrl }}/index.php/cari-buku" class="hover:text-emerald-600 transition-colors">Cari Buku</a>
                <a href="{{ $baseUrl }}/index.php/kontak" class="hover:text-emerald-600 transition-colors">Kontak Kami</a>
            </nav>

            
            <div class="mt-auto border-t border-gray-100 pt-6">
                <p class="text-xs text-gray-400 text-center font-medium">© 2026 UIC Press. All rights reserved.</p>
            </div>
        </div>

        <!-- MAIN LAYOUT WRAPPER -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-24">
            
            <!-- SECTION 1: LAYANAN MELIPUTI -->
            <section class="space-y-12">
                <div class="text-center max-w-xl mx-auto">
                    <h1 class="serif-title text-4xl sm:text-5xl font-extrabold text-gray-950 tracking-tight">Layanan Meliputi</h1>
                    <div class="w-16 h-1.5 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
                    <p class="text-gray-500 mt-4">Kami menyediakan berbagai layanan pendukung penerbitan terlengkap untuk menunjang karya berkualitas Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Service 1 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Layout Naskah</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Penataan letak isi buku secara sistematis, rapi, dan nyaman dibaca sesuai standar penerbitan.</p>
                    </div>

                    <!-- Service 2 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Edit & Sunting Naskah</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Pemeriksaan tata bahasa, penulisan kata, tanda baca, serta koherensi kalimat naskah Anda.</p>
                    </div>

                    <!-- Service 3 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-3.078 0L3.72 17.65a3 3 0 00-1.47 2.59v1.01a.75.75 0 00.75.75h18a.75.75 0 00.75-.75v-1.01a3 3 0 00-1.47-2.59l-2.732-1.528a3 3 0 00-3.078 0L12 17.25l-2.47-1.128z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Desain Cover</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Sampul orisinal menarik yang mewakili jiwa buku, digarap langsung oleh tim kreatif profesional.</p>
                    </div>

                    <!-- Service 4 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v14.25c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125V4.875zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v14.25c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125V4.875z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">ISBN/E-ISBN, Barcode</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Pengurusan registrasi identitas buku secara resmi ke database Perpustakaan Nasional.</p>
                    </div>

                    <!-- Service 5 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9s2.015-9 4.5-9m0 0a9.003 9.003 0 018.716 6.747M12 3a9.003 9.003 0 00-8.716 6.747M3.284 8.75h17.432M3.284 15.25h17.432" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Ukuran Buku (UNESCO)</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Penerbitan buku dengan ukuran akademis formal berskala internasional (A5 / 15.5 x 23 cm).</p>
                    </div>

                    <!-- Service 6 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h12v12H6V6z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12h19.5M12 2.25v19.5" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Laminating Cover</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Finishing sampul berkualitas dengan pilihan laminasi Doff (matte) maupun Glossy (mengilap).</p>
                    </div>

                    <!-- Service 7 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.578 4.087a8.625 8.625 0 11-11.156 0M12 2.25v6.75M12 11.25v6.75" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Finishing Binding</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Proses jilid buku kokoh (Perfect Binding / jilid lem panas) untuk menjamin lembaran buku awet.</p>
                    </div>

                    <!-- Service 8 -->
                    <div class="reveal-card bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-950 text-lg mb-2">Pencetakan & Pemasaran</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Pencetakan buku beresolusi tinggi, dilanjutkan promosi serta pemasaran lewat jalur e-commerce.</p>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: PROSES PENERBITAN (Peta Animasi Alur Kerja) -->
            <section id="proses-penerbitan" class="space-y-16 py-12">

                <div class="text-center max-w-2xl mx-auto">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 mb-4 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                        Alur Kerja Profesional
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-950 tracking-tight font-display">Proses Penerbitan Buku</h2>
                    <div class="w-16 h-1 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
                    <p class="text-gray-500 mt-4 text-sm leading-relaxed">
                        Kami menerapkan standar industri penerbitan yang terintegrasi, transparan, dan terstruktur untuk menghasilkan karya terbaik Anda.
                    </p>
                </div>

                <!-- Vertical Timeline Roadmap Container -->
                <div class="relative max-w-5xl mx-auto py-8 px-4 sm:px-6">
                    
                    <!-- Roadmap Main Path Line (Flowing Pulse) -->
                    <div class="absolute left-6 md:left-1/2 top-4 bottom-4 w-1.5 bg-gray-100 -translate-x-1/2 rounded-full overflow-hidden">
                        <div class="absolute top-0 w-full h-full timeline-flow-line"></div>
                    </div>

                    <!-- Step 1 (Left on desktop) -->
                    <div class="relative flex flex-col md:flex-row items-center justify-between mb-20 md:mb-24 group">
                        <!-- Milestone Circle -->
                        <div class="absolute left-0 md:left-1/2 -translate-x-1/2 z-20 step-circle-wrap">
                            <div class="step-circle">01</div>
                            <span class="orbit-dot orbit-dot-1"></span>
                            <span class="orbit-dot orbit-dot-2"></span>
                        </div>
                        <!-- Card Content -->
                        <div class="w-full md:w-[45%] pl-10 md:pl-0 md:text-right transition-all duration-300 hover:translate-y-[-4px]">
                            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-md hover:shadow-lg transition-all">
                                <div class="flex items-center gap-4 md:flex-row-reverse mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-emerald-600 tracking-wider uppercase">Langkah 01</span>
                                        <h3 class="font-extrabold text-gray-950 text-base sm:text-lg">Kirim Naskah</h3>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed md:text-right">
                                    Kirim naskah lengkap Anda (format .doc/docx) via email ke <a href="mailto:ibnuchaldunpress@gmail.com" class="text-emerald-600 font-bold hover:underline">ibnuchaldunpress@gmail.com</a> atau lewat portal mandiri kami.
                                </p>
                            </div>
                        </div>
                        <!-- Spacer -->
                        <div class="hidden md:block w-[45%]"></div>
                    </div>

                    <!-- Step 2 (Right on desktop) -->
                    <div class="relative flex flex-col md:flex-row items-center justify-between mb-20 md:mb-24 group">
                        <!-- Milestone Circle -->
                        <div class="absolute left-0 md:left-1/2 -translate-x-1/2 z-20 step-circle-wrap">
                            <div class="step-circle">02</div>
                            <span class="orbit-dot orbit-dot-1"></span>
                            <span class="orbit-dot orbit-dot-2"></span>
                        </div>
                        <!-- Spacer -->
                        <div class="hidden md:block w-[45%]"></div>
                        <!-- Card Content -->
                        <div class="w-full md:w-[45%] pl-10 md:pl-0 transition-all duration-300 hover:translate-y-[-4px]">
                            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-md hover:shadow-lg transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-emerald-600 tracking-wider uppercase">Langkah 02</span>
                                        <h3 class="font-extrabold text-gray-950 text-base sm:text-lg">Review Kelayakan</h3>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                                    Dewan editor eksternal dan reviewer ahli kami mengkaji substansi naskah Anda untuk menjamin kualitas standar ilmiah/akademik.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3 (Left on desktop) -->
                    <div class="relative flex flex-col md:flex-row items-center justify-between mb-20 md:mb-24 group">
                        <!-- Milestone Circle -->
                        <div class="absolute left-0 md:left-1/2 -translate-x-1/2 z-20 step-circle-wrap">
                            <div class="step-circle">03</div>
                            <span class="orbit-dot orbit-dot-1"></span>
                            <span class="orbit-dot orbit-dot-2"></span>
                        </div>
                        <!-- Card Content -->
                        <div class="w-full md:w-[45%] pl-10 md:pl-0 md:text-right transition-all duration-300 hover:translate-y-[-4px]">
                            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-md hover:shadow-lg transition-all">
                                <div class="flex items-center gap-4 md:flex-row-reverse mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.83 20.013a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-emerald-600 tracking-wider uppercase">Langkah 03</span>
                                        <h3 class="font-extrabold text-gray-950 text-base sm:text-lg">Editing &amp; Layout</h3>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed md:text-right">
                                    Proses penyuntingan naskah, koreksi tata bahasa, pembuatan desain cover eksklusif, serta layout halaman buku sesuai standar publikasi.
                                </p>
                            </div>
                        </div>
                        <!-- Spacer -->
                        <div class="hidden md:block w-[45%]"></div>
                    </div>

                    <!-- Step 4 (Right on desktop) -->
                    <div class="relative flex flex-col md:flex-row items-center justify-between mb-20 md:mb-24 group">
                        <!-- Milestone Circle -->
                        <div class="absolute left-0 md:left-1/2 -translate-x-1/2 z-20 step-circle-wrap">
                            <div class="step-circle">04</div>
                            <span class="orbit-dot orbit-dot-1"></span>
                            <span class="orbit-dot orbit-dot-2"></span>
                        </div>
                        <!-- Spacer -->
                        <div class="hidden md:block w-[45%]"></div>
                        <!-- Card Content -->
                        <div class="w-full md:w-[45%] pl-10 md:pl-0 transition-all duration-300 hover:translate-y-[-4px]">
                            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-md hover:shadow-lg transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 11.618a5 5 0 002.68 2.68m-2.68-2.68l-8 8m8-8l9-9m2.12 2.121a2.121 2.121 0 01-3 0L15 4.878m5.12 5.121a2.121 2.121 0 01-3 0L15 4.878m0 0L11.35 11.61" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-emerald-600 tracking-wider uppercase">Langkah 04</span>
                                        <h3 class="font-extrabold text-gray-950 text-base sm:text-lg">Pernyataan Keaslian</h3>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                                    Penandatanganan surat pernyataan keaslian karya bermaterai Rp 10.000 untuk legalitas hak cipta dan jaminan orisinalitas naskah.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 5 (Left on desktop) -->
                    <div class="relative flex flex-col md:flex-row items-center justify-between mb-20 md:mb-24 group">
                        <!-- Milestone Circle -->
                        <div class="absolute left-0 md:left-1/2 -translate-x-1/2 z-20 step-circle-wrap">
                            <div class="step-circle">05</div>
                            <span class="orbit-dot orbit-dot-1"></span>
                            <span class="orbit-dot orbit-dot-2"></span>
                        </div>
                        <!-- Card Content -->
                        <div class="w-full md:w-[45%] pl-10 md:pl-0 md:text-right transition-all duration-300 hover:translate-y-[-4px]">
                            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-md hover:shadow-lg transition-all">
                                <div class="flex items-center gap-4 md:flex-row-reverse mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25c-4.418 0-8 3.582-8 8s3.582 8 8 8 8-3.582 8-8-3.582-8-8-8zm0 2c3.314 0 6 2.686 6 6s-2.686 6-6 6-6-2.686-6-6 2.686-6 6-6zM11 11v6h2v-6h-2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-emerald-600 tracking-wider uppercase">Langkah 05</span>
                                        <h3 class="font-extrabold text-gray-950 text-base sm:text-lg">Pengajuan ISBN</h3>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed md:text-right">
                                    UIC Press mengurus pendaftaran buku ke Perpustakaan Nasional (Perpusnas) untuk mendapatkan nomor ISBN resmi dan katalog dalam terbitan.
                                </p>
                            </div>
                        </div>
                        <!-- Spacer -->
                        <div class="hidden md:block w-[45%]"></div>
                    </div>

                    <!-- Step 6 (Right on desktop) -->
                    <div class="relative flex flex-col md:flex-row items-center justify-between group">
                        <!-- Milestone Circle -->
                        <div class="absolute left-0 md:left-1/2 -translate-x-1/2 z-20 step-circle-wrap">
                            <div class="step-circle">06</div>
                            <span class="orbit-dot orbit-dot-1"></span>
                            <span class="orbit-dot orbit-dot-2"></span>
                        </div>
                        <!-- Spacer -->
                        <div class="hidden md:block w-[45%]"></div>
                        <!-- Card Content -->
                        <div class="w-full md:w-[45%] pl-10 md:pl-0 transition-all duration-300 hover:translate-y-[-4px]">
                            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-8 shadow-md hover:shadow-lg transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829C6.48 13.86 6.24 13.892 6 13.926m.72-.097a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0a2.25 2.25 0 01-2.24 2.156H8.58A2.25 2.25 0 016.34 18m11.32 0h-11.32m9.47-14.829l1.72 4.56m-8.19-4.56l-1.72 4.56m12.72.047a2.25 2.25 0 10-4.5 0M8.58 4.25h6.84m-8.19 0h-.008a2.25 2.25 0 00-2.243 2.077L4.5 12h15l-.65-5.673a2.25 2.25 0 00-2.242-2.077h-.008" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-emerald-600 tracking-wider uppercase">Langkah 06</span>
                                        <h3 class="font-extrabold text-gray-950 text-base sm:text-lg">Cetak &amp; Penyerahan</h3>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">
                                    Buku diproduksi menggunakan mesin cetak digital offset terbaik, dilanjutkan dengan pengiriman buku cetak ke alamat penulis.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

                <!-- Estimasi Waktu Highlight Section -->
                <div class="max-w-3xl mx-auto mt-16 bg-gradient-to-br from-emerald-600 to-teal-800 text-white rounded-3xl p-8 shadow-xl shadow-emerald-950/15 relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.1),transparent)] pointer-events-none"></div>
                    <div class="flex flex-col sm:flex-row items-center gap-6 relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-white shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="text-center sm:text-left space-y-1.5">
                            <h3 class="text-lg font-extrabold tracking-wide uppercase text-emerald-200">Estimasi Durasi Pengerjaan</h3>
                            <p class="text-2xl font-extrabold leading-tight">
                                Terbit dalam 2 - 3 Bulan
                            </p>
                            <p class="text-sm text-emerald-100/90 leading-relaxed">
                                Estimasi waktu pengerjaan dihitung sejak pengiriman naskah softfile pertama kali ke email resmi kami.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ═══ FAQ SECTION ═══ -->
            <section class="py-20 bg-white">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-12">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-4">
                            FAQ
                        </span>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">Pertanyaan yang Sering Ditanyakan</h2>
                        <p class="mt-3 text-gray-500 text-base">Temukan jawaban atas pertanyaan umum sebelum Anda memulai penerbitan.</p>
                    </div>

                    <div id="faq-list" class="space-y-3">
                        @php
                        $faqs = [
                            ['Berapa lama proses penerbitan buku?', 'Estimasi waktu penerbitan adalah <strong>2–3 bulan</strong> sejak naskah softfile diterima dan pembayaran terkonfirmasi. Durasi ini mencakup: review naskah (1–2 minggu), editing & layout (2–3 minggu), pengurusan ISBN (1–2 minggu), proses cetak (2–3 minggu), dan pengiriman.'],
                            ['Apakah ISBN dan hak cipta sudah termasuk dalam paket?', 'ISBN resmi dari Perpustakaan Nasional RI <strong>sudah termasuk</strong> di paket Standard dan Premium. Untuk paket Indie, pengurusan ISBN dapat ditambahkan sebagai layanan tambahan berbayar. Sertifikat Hak Cipta (KI) tersedia sebagai add-on di semua paket.'],
                            ['Apa perbedaan paket Indie, Standard, dan Premium?', '<strong>Indie</strong>: cocok untuk penerbitan mandiri dengan jumlah cetak kecil (10–25 eks), tanpa layanan editing mendalam. <strong>Standard</strong>: mencakup editing, layout profesional, ISBN, dan cetak 25–50 eks. <strong>Premium</strong>: layanan lengkap termasuk desain cover eksklusif, distribusi digital, sertifikasi HaKI, dan cetak 50–100 eks.'],
                            ['Berapa jumlah minimum cetak yang diperbolehkan?', 'Minimum cetak adalah <strong>10 eksemplar</strong> untuk paket Indie. Paket Standard minimal 25 eksemplar, dan Premium minimal 50 eksemplar. Untuk kebutuhan di luar batas ini, silakan konsultasikan langsung dengan tim kami.'],
                            ['Format naskah apa yang harus dikirimkan?', 'Kami menerima naskah dalam format <strong>Microsoft Word (.docx)</strong> atau <strong>Google Docs</strong>. Naskah harus menggunakan font Times New Roman 12pt, spasi 1,5, dengan margin standar. Template naskah resmi tersedia untuk diunduh setelah pendaftaran.'],
                            ['Bagaimana cara melakukan pembayaran?', 'Pembayaran dapat dilakukan melalui <strong>Virtual Account (Bank BCA, Mandiri, BNI, BRI)</strong> atau <strong>QRIS</strong>. Setelah pendaftaran dikonfirmasi, admin akan mengirimkan nomor virtual account dan batas waktu pembayaran melalui WhatsApp dan email terdaftar.'],
                            ['Apakah naskah saya dijaga kerahasiaannya?', 'Ya, seluruh naskah yang dikirimkan ke UIC Press dijaga kerahasiaannya. Kami menandatangani <strong>Perjanjian Kerahasiaan (NDA)</strong> dengan setiap penulis sebelum proses review dimulai.'],
                            ['Bagaimana jika saya ingin cetak ulang buku saya?', 'Cetak ulang bisa dilakukan kapan saja dengan menghubungi tim kami. File master layout akan disimpan selama <strong>5 tahun</strong> setelah penerbitan pertama, sehingga proses cetak ulang lebih cepat dan biaya lebih efisien.'],
                        ];
                        @endphp

                        @foreach($faqs as $i => $faq)
                        <div class="faq-item border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200" id="faq-{{ $i }}">
                            <button onclick="toggleFaq({{ $i }})"
                                    class="w-full flex items-center justify-between px-6 py-5 text-left bg-white hover:bg-gray-50 transition-colors duration-150 focus:outline-none group">
                                <span class="text-[15px] font-bold text-gray-800 pr-4 group-hover:text-emerald-700 transition-colors">{{ $faq[0] }}</span>
                                <span id="faq-icon-{{ $i }}" class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center transition-transform duration-300">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </button>
                            <div id="faq-body-{{ $i }}" class="faq-body hidden px-6 pb-5">
                                <div class="h-px bg-gray-100 mb-4"></div>
                                <p class="text-gray-500 text-[14px] leading-relaxed">{!! $faq[1] !!}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-10 text-center">
                        <p class="text-gray-400 text-sm">Tidak menemukan jawaban yang Anda cari?</p>
                        <a href="{{ $baseUrl }}/index.php/kontak"
                           class="inline-flex items-center gap-2 mt-3 px-6 py-3 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 transition-all duration-200 shadow-lg shadow-emerald-600/20">
                            Hubungi Tim Kami Langsung
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <script>
        function toggleFaq(idx) {
            const body = document.getElementById('faq-body-' + idx);
            const icon = document.getElementById('faq-icon-' + idx);
            const isOpen = !body.classList.contains('hidden');

            // Close all
            document.querySelectorAll('.faq-body').forEach(b => b.classList.add('hidden'));
            document.querySelectorAll('[id^="faq-icon-"]').forEach(ic => {
                ic.style.transform = 'rotate(0deg)';
                ic.parentElement.closest('.faq-item').style.borderColor = '#f3f4f6';
            });

            // Open clicked (if it was closed)
            if (!isOpen) {
                body.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
                document.getElementById('faq-' + idx).style.borderColor = '#d1fae5';
            }
        }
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
                            <li><a href="#proses-penerbitan" class="hover:text-white transition-colors">Alur Proses Penerbitan</a></li>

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

        <script>
            // Mobile menu drawer toggle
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

            document.addEventListener('DOMContentLoaded', () => {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('reveal-active');
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

                // Stagger reveal-step delays logically based on the step number
                document.querySelectorAll('.reveal-step').forEach((el) => {
                    const node = el.querySelector('.step-node');
                    if (node) {
                        const stepNum = parseInt(node.textContent.trim(), 10);
                        if (!isNaN(stepNum)) {
                            el.style.setProperty('--reveal-delay', `${(stepNum - 1) * 120}ms`);
                        }
                    }
                    observer.observe(el);
                });

                // Stagger reveal-card delays by index
                document.querySelectorAll('.reveal-card').forEach((el, index) => {
                    el.style.setProperty('--reveal-delay', `${(index % 4) * 100}ms`);
                    observer.observe(el);
                });

                // Proximity tracker for flying mascot book (📖)
                const mascot = document.querySelector('.mascot-runner');
                const stepNodes = document.querySelectorAll('.lg\\:block .step-node');
                
                if (mascot && stepNodes.length > 0) {
                    function checkProximity() {
                        const mRect = mascot.getBoundingClientRect();
                        const mx = mRect.left + mRect.width / 2;
                        const my = mRect.top + mRect.height / 2;
                        
                        stepNodes.forEach(node => {
                            const nRect = node.getBoundingClientRect();
                            const nx = nRect.left + nRect.width / 2;
                            const ny = nRect.top + nRect.height / 2;
                            
                            const dist = Math.hypot(mx - nx, my - ny);
                            // If mascot is within 65px of the step node center
                            if (dist < 65) {
                                node.classList.add('active-glow');
                            } else {
                                node.classList.remove('active-glow');
                            }
                        });
                        requestAnimationFrame(checkProximity);
                    }
                    requestAnimationFrame(checkProximity);
                }
            });
        </script>
    </body>
</html>
