@php
    $baseUrl = str_replace('/index.php', '', url('/'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cari Buku | UIC Press</title>
        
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
            
            /* Capsule Search Customizations */
            .search-capsule {
                background: white;
                box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.15);
                border: 1.5px solid rgba(16, 185, 129, 0.15);
            }
            .search-capsule:focus-within {
                border-color: #059669;
                box-shadow: 0 10px 30px -5px rgba(16, 185, 129, 0.25);
            }

            /* Pulsing animation for Voice Search Modal */
            @keyframes pulse-ring {
                0% {
                    transform: scale(0.95);
                    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5);
                }
                70% {
                    transform: scale(1);
                    box-shadow: 0 0 0 20px rgba(16, 185, 129, 0);
                }
                100% {
                    transform: scale(0.95);
                    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
                }
            }
            .pulse-record {
                animation: pulse-ring 1.8s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }
        </style>
    </head>
    <body class="bg-slate-50 min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">
        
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
                        <a href="{{ $baseUrl }}/index.php/kontak" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Kontak Kami</a>
                    </nav>


                    <div class="flex items-center gap-4">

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
                <a href="{{ $baseUrl }}/index.php/layanan" class="hover:text-emerald-600 transition-colors">Layanan</a>
                <a href="{{ $baseUrl }}/index.php/panduan" class="hover:text-emerald-600 transition-colors">Panduan</a>
                <a href="{{ $baseUrl }}/index.php/cari-buku" class="hover:text-emerald-600 transition-colors font-bold text-emerald-600">Cari Buku</a>
                <a href="{{ $baseUrl }}/index.php/kontak" class="hover:text-emerald-600 transition-colors">Kontak Kami</a>
            </nav>

            
            <div class="mt-auto border-t border-gray-100 pt-6">
                <p class="text-xs text-gray-400 text-center font-medium">© 2026 UIC Press. All rights reserved.</p>
            </div>
        </div>

        <!-- MAIN CONTAINER -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full space-y-10">
            
            <!-- HEADER INFO & BIG SEARCH CAPSULE -->
            <div class="bg-white border border-gray-100 rounded-3xl p-6 sm:p-10 shadow-lg text-center space-y-8 relative overflow-hidden">
                <div class="absolute -top-16 -right-16 w-32 h-32 bg-emerald-500/5 rounded-full blur-xl"></div>
                <div class="absolute -bottom-16 -left-16 w-32 h-32 bg-teal-500/5 rounded-full blur-xl"></div>
                
                <div class="max-w-xl mx-auto space-y-3 relative z-10">
                    <span class="text-xs font-bold text-emerald-600 tracking-wider uppercase bg-emerald-50 px-3 py-1 rounded-full">Katalog Pintar</span>
                    <h1 class="serif-title text-3xl sm:text-4xl font-extrabold text-gray-950 tracking-tight leading-tight">Cari & Temukan Buku Akademik</h1>
                    <p class="text-xs sm:text-sm text-gray-500">Gunakan kotak pencarian atau gunakan asisten rekam suara untuk mempermudah temuan buku Anda.</p>
                </div>

                <!-- BIG VOICE CAPSULE SEARCH BAR -->
                <div class="max-w-2xl mx-auto relative z-10">
                    <div class="search-capsule bg-white rounded-full p-2 flex items-center shadow-md border border-emerald-500/10">
                        
                        <!-- Search input & icon -->
                        <div class="flex items-center flex-grow pl-3 pr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-gray-400 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z" />
                            </svg>
                            <input 
                                type="text" 
                                id="search-input" 
                                oninput="filterBooks()"
                                placeholder="Ketik judul buku, nama penulis, atau tema..." 
                                class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-gray-900 placeholder-gray-400 pl-2.5 py-1"
                            >
                        </div>
                        
                        <!-- Divider -->
                        <div class="w-px h-6 bg-gray-200 hidden sm:block"></div>

                        <!-- Dropdown Category -->
                        <div class="relative pl-3 pr-2 hidden sm:block shrink-0">
                            <select 
                                id="category-select" 
                                onchange="filterBooks()"
                                class="bg-transparent border-0 outline-none focus:ring-0 text-xs font-bold text-gray-700 pr-8 cursor-pointer appearance-none py-1"
                            >
                                <option value="all">Semua Kategori</option>
                                <option value="Pendidikan & Teknologi">Pendidikan & Teknologi</option>
                                <option value="Bisnis & Manajemen">Bisnis & Manajemen</option>
                                <option value="Sains & Kimia">Sains & Kimia</option>
                                <option value="Sosial & Budaya">Sosial & Budaya</option>
                                <option value="Hukum & Legalitas">Hukum & Legalitas</option>
                                <option value="Teknologi & Informasi">Teknologi & Informasi</option>
                                <option value="Ekonomi & Moneter">Ekonomi & Moneter</option>
                                <option value="Lingkungan & Ekologi">Lingkungan & Ekologi</option>
                                <option value="Sosial & Politik">Sosial & Politik</option>
                            </select>
                            <span class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </span>
                        </div>

                        <!-- Divider -->
                        <div class="w-px h-6 bg-gray-200"></div>

                        <!-- Voice Mic Button -->
                        <button 
                            type="button" 
                            onclick="startVoiceSearch()"
                            title="Cari dengan suara"
                            class="p-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-full ml-1.5 transition-colors shrink-0"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                            </svg>
                        </button>
                        
                        <!-- Search Button -->
                        <button 
                            type="button" 
                            onclick="filterBooks()"
                            class="py-2.5 px-5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-full ml-1.5 transition-colors shadow-md shadow-emerald-600/10 shrink-0"
                        >
                            Cari
                        </button>

                    </div>
                </div>
            </div>

            <!-- DYNAMIC RESULTS VIEW -->
            <div class="space-y-6">
                
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900 tracking-tight">Katalog Hasil Temuan</h2>
                        <p class="text-xs text-gray-400 mt-0.5"><span id="results-count" class="font-bold text-emerald-600">0</span> buku tersedia</p>
                    </div>
                </div>

                <!-- Grid container for book results -->
                <div id="books-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    <!-- Populated by JS -->
                </div>

                <!-- Empty State -->
                <div id="empty-state" class="hidden text-center py-20 bg-white border border-gray-100 rounded-3xl space-y-4">
                    <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-900">Buku tidak ditemukan</h3>
                        <p class="text-xs text-gray-500">Coba ganti kata kunci atau pilih kategori yang berbeda.</p>
                    </div>
                </div>

            </div>

        </main>

        <!-- FOOTER: Solid Green Banner with rich footer elements -->
        <footer class="mt-auto bg-emerald-900 text-emerald-100">
            <!-- Solid Emerald Top Banner -->
            <div class="bg-emerald-600 py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-left text-white">
                        <h3 class="serif-title text-2xl font-bold">Siap Menerbitkan Naskah Anda?</h3>
                        <p class="text-sm text-emerald-100/90 mt-2">Dapatkan estimasi biaya gratis dan panduan review lengkap dari Editor kami.</p>
                    </div>
                    <a href="https://wa.me/6281234567890?text=Halo%20UIC%20Press%2C%20saya%20ingin%20konsultasi%20penerbitan%20naskah." target="_blank" class="px-6 py-3.5 bg-emerald-950 hover:bg-emerald-900 text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-emerald-950/20 hover:translate-y-[-2px] flex items-center gap-2">
                        <span>Konsultasi Naskah</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Bottom footer info links -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-black text-lg">U</div>
                            <span class="font-extrabold text-sm text-white tracking-wide">UIC PRESS</span>
                        </div>
                        <p class="text-xs text-emerald-200/70 leading-relaxed">Penerbit Buku Akademik dan Riset Terpercaya Universitas Ibnu Chaldun Jakarta.</p>
                    </div>

                    <div>
                        <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Layanan Kami</h4>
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

        <!-- VOICE SEARCH MODAL SIMULATION -->
        <div id="voice-modal" class="fixed inset-0 z-[9999] bg-gray-950/65 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300 opacity-0 pointer-events-none">
            <div class="bg-white rounded-3xl overflow-hidden shadow-2xl max-w-sm w-full p-8 text-center space-y-6 relative transform scale-95 transition-transform duration-300" id="voice-card">
                
                <h3 class="text-lg font-bold text-gray-900">Pencarian Suara</h3>
                
                <!-- Pulsing Microphone Visual -->
                <div class="relative w-24 h-24 mx-auto flex items-center justify-center">
                    <div class="absolute inset-0 rounded-full bg-emerald-500/15 pulse-record"></div>
                    <div class="w-16 h-16 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-lg relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-1">
                    <p id="voice-status" class="text-sm font-bold text-gray-800">Mendengarkan...</p>
                    <p class="text-xs text-gray-400">Silakan ucapkan kata kunci pencarian Anda</p>
                </div>

                <button type="button" onclick="stopVoiceSearchSim()" class="w-full py-3 bg-gray-50 hover:bg-gray-100 text-gray-500 font-bold text-xs rounded-xl transition-all border border-gray-150">
                    Batal
                </button>
            </div>
        </div>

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
            // Database containing all 15 books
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

            // Mobile menu toggle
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

            // Focus search input
            function focusSearch() {
                const input = document.getElementById('search-input');
                if (input) {
                    input.focus();
                }
            }

            // Render book grid dynamically
            function renderBooks(filteredList) {
                const grid = document.getElementById('books-grid');
                const empty = document.getElementById('empty-state');
                const count = document.getElementById('results-count');
                
                if (!grid) return;
                grid.innerHTML = '';
                
                count.textContent = filteredList.length;

                if (filteredList.length === 0) {
                    grid.classList.add('hidden');
                    empty.classList.remove('hidden');
                    return;
                }

                grid.classList.remove('hidden');
                empty.classList.add('hidden');

                filteredList.forEach(book => {
                    const card = document.createElement('div');
                    card.className = `book-card flex flex-col justify-between bg-white border border-emerald-500/10 hover:border-emerald-500/30 rounded-2xl p-4 shadow-sm hover:shadow-lg cursor-pointer transition-all duration-300 transform hover:translate-y-[-2px]`;
                    card.onclick = () => openBookModalByTitle(book.title);

                    // Price HTML
                    let priceText = book.price;
                    let actionBtn = `
                        <button class="p-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                    `;
                    if (book.tag === 'SOON') {
                        actionBtn = `<span class="text-[9px] font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded">SOON</span>`;
                    } else if (book.tag === 'PRE-ORDER') {
                        actionBtn = `<span class="text-[9px] font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded">PO</span>`;
                    }

                    card.innerHTML = `
                        <div>
                            <div class="w-full aspect-[3/4] rounded-lg bg-gradient-to-br ${book.gradient} text-white p-4 flex flex-col justify-between shadow-md relative overflow-hidden select-none">
                                <div class="absolute inset-y-0 left-0 w-2 bg-gradient-to-r from-black/10 to-transparent"></div>
                                <span class="text-[9px] tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full w-max font-bold z-10">${book.tag}</span>
                                <h4 class="serif-title text-xs font-bold leading-tight line-clamp-3 z-10">${book.title}</h4>
                                <span class="text-[8px] font-medium opacity-80 z-10">${book.author}</span>
                            </div>
                            <div class="mt-4 space-y-1">
                                <h3 class="font-bold text-gray-900 text-xs line-clamp-1">${book.title}</h3>
                                <p class="text-[10px] text-gray-400">${book.author}</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-900">${priceText}</span>
                            ${actionBtn}
                        </div>
                    `;
                    grid.appendChild(card);
                });
            }

            // Filter logic
            function filterBooks() {
                const query = document.getElementById('search-input').value.toLowerCase().trim();
                const category = document.getElementById('category-select').value;
                
                const filtered = Object.values(BOOKS_DB).filter(book => {
                    const matchQuery = book.title.toLowerCase().includes(query) || 
                                       book.author.toLowerCase().includes(query) || 
                                       book.synopsis.toLowerCase().includes(query);
                    const matchCat = category === 'all' || book.category === category;
                    return matchQuery && matchCat;
                });
                
                renderBooks(filtered);
            }

            // Voice search simulation & real Web Speech engine
            let recognition;
            let voiceTimeout;
            
            function startVoiceSearch() {
                const modal = document.getElementById('voice-modal');
                const card = document.getElementById('voice-card');
                const status = document.getElementById('voice-status');
                
                status.textContent = "Mendengarkan suara Anda...";
                
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.classList.add('opacity-100', 'pointer-events-auto');
                card.classList.remove('scale-95');
                card.classList.add('scale-100');

                // Check for Web Speech API support
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                if (SpeechRecognition) {
                    recognition = new SpeechRecognition();
                    recognition.lang = 'id-ID';
                    recognition.interimResults = false;
                    recognition.maxAlternatives = 1;

                    recognition.onstart = function() {
                        status.textContent = "Silakan bicara sekarang...";
                    };

                    recognition.onerror = function(event) {
                        console.error('Speech recognition error', event.error);
                        status.textContent = "Gagal mengakses mikrofon. Menggunakan simulasi...";
                        voiceTimeout = setTimeout(() => {
                            simulateVoiceSearchFallback();
                        }, 1800);
                    };

                    recognition.onresult = function(event) {
                        const transcript = event.results[0][0].transcript;
                        status.textContent = `Mendeteksi: "${transcript}"`;
                        
                        setTimeout(() => {
                            stopVoiceSearch();
                            const searchInput = document.getElementById('search-input');
                            if (searchInput) {
                                searchInput.value = transcript;
                                filterBooks();
                            }
                        }, 1200);
                    };

                    recognition.start();
                } else {
                    status.textContent = "Browser tidak mendukung mikrofon langsung. Menggunakan simulasi...";
                    voiceTimeout = setTimeout(() => {
                        simulateVoiceSearchFallback();
                    }, 1800);
                }
            }

            function simulateVoiceSearchFallback() {
                const status = document.getElementById('voice-status');
                status.textContent = 'Mendeteksi (Simulasi): "Keamanan Siber"...';
                
                setTimeout(() => {
                    stopVoiceSearch();
                    const searchInput = document.getElementById('search-input');
                    if (searchInput) {
                        searchInput.value = "Keamanan Siber";
                        filterBooks();
                    }
                }, 1500);
            }

            function stopVoiceSearch() {
                if (recognition) {
                    try {
                        recognition.stop();
                    } catch(e) {}
                }
                if (voiceTimeout) clearTimeout(voiceTimeout);
                
                const modal = document.getElementById('voice-modal');
                const card = document.getElementById('voice-card');
                
                modal.classList.remove('opacity-100', 'pointer-events-auto');
                modal.classList.add('opacity-0', 'pointer-events-none');
                card.classList.remove('scale-100');
                card.classList.add('scale-95');
            }

            // Map HTML button click to new function
            function stopVoiceSearchSim() {
                stopVoiceSearch();
            }


            // Interactive Details Modal
            function openBookModalByTitle(title) {
                // Find matching key
                let matchedKey = null;
                for (let key in BOOKS_DB) {
                    if (title.toLowerCase().includes(key.toLowerCase()) || key.toLowerCase().includes(title.toLowerCase())) {
                        matchedKey = key;
                        break;
                    }
                }
                if (!matchedKey) matchedKey = Object.keys(BOOKS_DB)[0];
                const book = BOOKS_DB[matchedKey];
                
                // Populate Modal details
                document.getElementById('modal-cover-title').textContent = book.title;
                document.getElementById('modal-cover-author').textContent = book.author;
                document.getElementById('modal-tag').textContent = book.tag;
                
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
                    const allKeys = Object.keys(BOOKS_DB);
                    const filteredKeys = allKeys.filter(k => k !== matchedKey);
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

            // Init page
            document.addEventListener('DOMContentLoaded', () => {
                // Render all books on first load
                renderBooks(Object.values(BOOKS_DB));

                // If URL has search query parameter, auto fill it
                const params = new URLSearchParams(window.location.search);
                const queryParam = params.get('q');
                if (queryParam) {
                    const searchInput = document.getElementById('search-input');
                    if (searchInput) {
                        searchInput.value = queryParam;
                        filterBooks();
                    }
                }

                // If URL has voice parameter, trigger voice search immediately
                if (params.get('voice') === 'true') {
                    startVoiceSearch();
                }
            });

        </script>
    </body>
</html>
