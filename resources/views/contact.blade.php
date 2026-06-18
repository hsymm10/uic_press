<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Hubungi Kami & FAQ | UIC Press</title>
        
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
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Layanan</a>
                        <a href="{{ $baseUrl }}/index.php/panduan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Panduan</a>
                        <a href="{{ $baseUrl }}/index.php/pantau-progres" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Pantau Progres</a>
                        <a href="{{ $baseUrl }}/index.php/kontak" class="text-[15px] font-bold text-emerald-600 transition-colors duration-200 relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Kontak Kami</a>
                    </nav>

                    <!-- Search Input & Auth -->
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
                <a href="{{ $baseUrl }}/index.php/layanan" class="hover:text-emerald-600 transition-colors">Layanan</a>
                <a href="{{ $baseUrl }}/index.php/panduan" class="hover:text-emerald-600 transition-colors">Panduan</a>
                <a href="{{ $baseUrl }}/index.php/kontak" class="text-emerald-600 font-bold">Kontak Kami</a>
            </nav>
            
            <div class="mt-auto border-t border-gray-100 pt-6">
                <p class="text-xs text-gray-400 text-center font-medium">© 2026 UIC Press. All rights reserved.</p>
            </div>
        </div>

        <!-- MAIN LAYOUT WRAPPER -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
            
            <!-- SECTION 1: HEADER & MAPS + FORM -->
            <section class="space-y-10">
                <div class="text-center">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 mb-3 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Hubungi Kami
                    </span>
                    <h1 class="serif-title text-4xl sm:text-5xl font-extrabold text-gray-950 tracking-tight">Hubungi Kami</h1>
                    <div class="w-16 h-1.5 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
                    <p class="text-gray-500 mt-4 max-w-xl mx-auto text-sm">Ada pertanyaan atau ingin berkonsultasi mengenai penerbitan buku Anda? Tim kami siap melayani Anda.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Left: Contact info cards + Maps -->
                    <div class="lg:col-span-7 space-y-6">
                        <!-- Map Frame -->
                        <div class="rounded-2xl overflow-hidden h-[300px] sm:h-[380px] shadow-md relative border border-gray-100 bg-gray-50">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.4526685811776!2d106.88371307584164!3d-6.203866260773667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1165a25b6ff%3A0xe13c6e944747eb!2sUniversitas%20Ibnu%20Chaldun%20Jakarta!5e0!3m2!1sid!2sid!4v1718712345678!5m2!1sid!2sid" 
                                class="absolute inset-0 w-full h-full border-0" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Card Address -->
                            <div class="bg-white border border-gray-100 shadow-sm p-4 rounded-xl flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wider mb-1">Alamat Redaksi</h4>
                                <p class="text-[11px] text-gray-500 leading-relaxed">Jl. Raya Pemuda I No.9, RT.8/RW.5, Pulo Gadung, Jakarta Timur</p>
                            </div>

                            <!-- Card Phone -->
                            <div class="bg-white border border-gray-100 shadow-sm p-4 rounded-xl flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.502-5.127-3.805-6.63-6.63l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wider mb-1">Hubungi WA</h4>
                                <p class="text-[11px] text-gray-500 leading-relaxed">+62 812-3456-7890<br>(Pelayanan WhatsApp)</p>
                            </div>

                            <!-- Card Email -->
                            <div class="bg-white border border-gray-100 shadow-sm p-4 rounded-xl flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wider mb-1">Email Resmi</h4>
                                <p class="text-[11px] text-emerald-700 font-medium leading-relaxed">ibnuchaldunpress@gmail.com</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Beautiful Message Form -->
                    <div class="lg:col-span-5 bg-white border border-gray-100 shadow-xl rounded-2xl p-6 sm:p-8">
                        <h3 class="serif-title text-xl font-bold text-gray-950 mb-1">Kirim Pesan</h3>
                        <p class="text-xs text-gray-500 mb-6">Gunakan formulir di bawah ini untuk mengirim pesan langsung ke editor kami.</p>
                        
                        <form id="contact-form" onsubmit="submitContactForm(event)" class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: Dr. Ahmad Subarjo">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Email Anda</label>
                                <input type="email" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: ahmad@gmail.com">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Subjek Pesan</label>
                                <input type="text" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Contoh: Konsultasi Buku Referensi / Cetak Khusus">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1">Isi Pesan Anda</label>
                                <textarea required rows="4" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 outline-none transition-all duration-200 text-xs" placeholder="Tuliskan pertanyaan atau detail konsultasi Anda secara lengkap..."></textarea>
                            </div>

                            <button type="submit" id="btn-submit-contact" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition-all shadow-md shadow-emerald-600/15 flex items-center justify-center gap-2 hover:translate-y-[-1px]">
                                <span>Kirim Pesan Sekarang</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: INTERACTIVE FAQ (ACCORDION STYLE) -->
            <section class="max-w-4xl mx-auto space-y-8">
                <div class="text-center">
                    <h2 class="serif-title text-3xl font-extrabold text-gray-950 tracking-tight">Frequently Asked Questions</h2>
                    <div class="w-12 h-1 bg-emerald-600 mx-auto mt-3 rounded-full"></div>
                    <p class="text-gray-500 mt-3 text-xs sm:text-sm">Pertanyaan umum seputar penerbitan, pengurusan ISBN, dan skema royalti naskah di UIC Press.</p>
                </div>

                <div class="space-y-4">
                    <!-- FAQ 1 -->
                    <div class="border border-gray-150 rounded-2xl bg-white shadow-sm transition-all duration-300 hover:shadow-md">
                        <button type="button" onclick="toggleFaq(1)" class="w-full flex items-center justify-between p-5 text-left font-bold text-gray-950 text-sm sm:text-base focus:outline-none select-none">
                            <span>Bagaimana cara menerbitkan buku secara mandiri di UIC Press?</span>
                            <svg id="faq-icon-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-emerald-600 transition-transform duration-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div id="faq-answer-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-5 pt-0 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50">
                                Anda dapat menggunakan <strong>Portal Mandiri</strong> di halaman beranda kami. Lengkapi profil Anda, pilih spesifikasi teknis cetak buku, selesaikan simulasi pembayaran dummy, lalu kirim rincian berkas ke WhatsApp resmi kami. Editor kami akan memvalidasi naskah Anda segera setelah berkas diterima.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="border border-gray-150 rounded-2xl bg-white shadow-sm transition-all duration-300 hover:shadow-md">
                        <button type="button" onclick="toggleFaq(2)" class="w-full flex items-center justify-between p-5 text-left font-bold text-gray-950 text-sm sm:text-base focus:outline-none select-none">
                            <span>Berapa lama waktu proses penerbitan buku hingga siap cetak?</span>
                            <svg id="faq-icon-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-emerald-600 transition-transform duration-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div id="faq-answer-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-5 pt-0 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50">
                                Secara rata-rata, proses memakan waktu <strong>2 hingga 4 minggu</strong>. Durasi ini mencakup penyuntingan (editing), penataan tata letak halaman (layouting), pembuatan desain sampul (cover design), serta pengajuan antrean International Standard Book Number (ISBN) resmi di Perpustakaan Nasional RI.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="border border-gray-150 rounded-2xl bg-white shadow-sm transition-all duration-300 hover:shadow-md">
                        <button type="button" onclick="toggleFaq(3)" class="w-full flex items-center justify-between p-5 text-left font-bold text-gray-950 text-sm sm:text-base focus:outline-none select-none">
                            <span>Apakah saya bisa mencetak dalam jumlah kustom di luar paket?</span>
                            <svg id="faq-icon-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-emerald-600 transition-transform duration-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div id="faq-answer-3" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-5 pt-0 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50">
                                Sangat bisa! Kami menyediakan pilihan paket cetak hemat 5, 10, dan 50 eksemplar untuk kebutuhan terbatas. Apabila Anda membutuhkan pencetakan dalam volume besar (lebih dari 100 eksemplar), Anda bisa berdiskusi langsung dengan tim Support kami untuk mendapatkan skema harga grosir pencetakan massal.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="border border-gray-150 rounded-2xl bg-white shadow-sm transition-all duration-300 hover:shadow-md">
                        <button type="button" onclick="toggleFaq(4)" class="w-full flex items-center justify-between p-5 text-left font-bold text-gray-950 text-sm sm:text-base focus:outline-none select-none">
                            <span>Bagaimana skema bagi hasil/royalti penjualan buku bagi penulis?</span>
                            <svg id="faq-icon-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-emerald-600 transition-transform duration-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div id="faq-answer-4" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-5 pt-0 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50">
                                Pada model penerbitan mandiri (indie), penulis memegang hak cipta penuh atas bukunya. Penulis menerima keuntungan penuh (100% margin) atas buku yang dijual secara mandiri. Bila penulis mempercayakan pemasaran & distribusi digital pada jaringan e-commerce UIC Press, royalti bersih bagi penulis adalah 15-20% dari harga eceran nasional, yang dilaporkan per semester.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="border border-gray-150 rounded-2xl bg-white shadow-sm transition-all duration-300 hover:shadow-md">
                        <button type="button" onclick="toggleFaq(5)" class="w-full flex items-center justify-between p-5 text-left font-bold text-gray-950 text-sm sm:text-base focus:outline-none select-none">
                            <span>Apakah naskah saya akan otomatis mendapatkan ISBN?</span>
                            <svg id="faq-icon-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-emerald-600 transition-transform duration-300">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div id="faq-answer-5" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-5 pt-0 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50">
                                Ya. Seluruh paket publikasi di UIC Press sudah bebas biaya pengurusan ISBN & e-ISBN resmi ke Perpustakaan Nasional RI. Penulis hanya perlu melengkapi persyaratan administrasi seperti Surat Pernyataan Keaslian Karya bermeterai, KTP penulis, serta draf sinopsis ringkas.
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- FOOTER: Solid Green Banner with rich footer elements -->
        <footer class="mt-auto bg-emerald-900 text-emerald-100">
            <!-- Solid Emerald Top Banner -->
            <div class="bg-emerald-600 py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="text-xl sm:text-2xl font-bold text-white">Ingin menerbitkan buku karya ilmiah Anda sendiri?</h3>
                        <p class="text-emerald-50 mt-1 text-sm sm:text-base">Konsultasikan naskah Anda secara gratis dengan tim editor kami.</p>
                    </div>
                    <a href="https://wa.me/6281234567890" target="_blank" class="px-6 py-3 bg-white text-emerald-800 font-bold rounded-xl shadow-md hover:bg-emerald-50 transition-all hover:scale-105">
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

        <script>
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

            // Accordion FAQ Toggles
            function toggleFaq(id) {
                const answer = document.getElementById(`faq-answer-${id}`);
                const icon = document.getElementById(`faq-icon-${id}`);
                if (!answer || !icon) return;

                const isOpen = !answer.classList.contains('max-h-0');

                // Close all items
                document.querySelectorAll('[id^="faq-answer-"]').forEach(item => {
                    item.style.maxHeight = '0px';
                    item.classList.add('max-h-0');
                });
                document.querySelectorAll('[id^="faq-icon-"]').forEach(ico => {
                    ico.classList.remove('rotate-180');
                });

                // Open current item if it was closed
                if (!isOpen) {
                    answer.classList.remove('max-h-0');
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    icon.classList.add('rotate-180');
                }
            }

            // Contact Form Submit Handler
            function submitContactForm(e) {
                e.preventDefault();
                const btn = document.getElementById('btn-submit-contact');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengirim Pesan...
                `;

                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    document.getElementById('contact-form').reset();
                    alert('Pesan Anda telah berhasil dikirim! Tim redaksi kami akan membalas melalui email Anda dalam waktu 1x24 jam.');
                }, 1500);
            }
        </script>
    </body>
</html>
