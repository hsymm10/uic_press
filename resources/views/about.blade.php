<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tentang Kami | UIC Press</title>
        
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
                        <a href="{{ $baseUrl }}/index.php/tentang-kami" class="text-[15px] font-bold text-emerald-600 transition-colors duration-200 relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Tentang Kami</a>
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
                <a href="{{ $baseUrl }}/index.php/pantau-progres" class="hover:text-emerald-600 transition-colors">Pantau Progres</a>
                <a href="{{ $baseUrl }}/index.php/cari-buku" class="hover:text-emerald-600 transition-colors">Cari Buku</a>
                <a href="{{ $baseUrl }}/index.php/kontak" class="hover:text-emerald-600 transition-colors">Kontak Kami</a>
            </nav>

            
            <div class="mt-auto border-t border-gray-100 pt-6">
                <p class="text-xs text-gray-400 text-center font-medium">© 2026 UIC Press. All rights reserved.</p>
            </div>
        </div>

        <!-- MAIN LAYOUT WRAPPER -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-20">
            
            <!-- SECTION 1: INSTITUTION PROFILE -->
            <section class="space-y-10">
                <div class="text-center">
                    <h1 class="serif-title text-4xl sm:text-5xl font-extrabold text-gray-950 tracking-tight">Universitas Ibnu Chaldun</h1>
                    <div class="w-16 h-1.5 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <!-- Image Area -->
                    <div class="lg:col-span-6">
                        <div class="relative group overflow-hidden rounded-2xl shadow-xl border border-gray-100">
                            <div class="absolute inset-0 bg-emerald-950/20 z-10 transition-opacity duration-300 group-hover:opacity-0"></div>
                            <img src="{{ asset('images/campus_library.png') }}" alt="Perpustakaan Universitas Ibnu Chaldun" class="w-full aspect-[4/3] object-cover object-center transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        </div>
                    </div>
                    <!-- Description Area -->
                    <div class="lg:col-span-6 space-y-6 text-gray-600 leading-relaxed text-justify">
                        <p>
                            <strong>Universitas Ibnu Chaldun Press (UIC Press)</strong> merupakan lembaga penerbitan akademis resmi di bawah naungan Universitas Ibnu Chaldun Jakarta. Didirikan dengan komitmen kuat untuk memfasilitasi publikasi ilmiah, buku ajar, monograf, hasil penelitian, serta karya kreatif dari segenap civitas akademika dan masyarakat luas.
                        </p>
                        <p>
                            Sebagai perpanjangan tangan universitas dalam menyebarluaskan ilmu pengetahuan, kami mendedikasikan diri untuk memproduksi buku-buku bermutu tinggi dengan proses editorial yang ketat, tata letak yang profesional, serta desain visual yang memikat demi menjaga marwah keilmuan naskah yang diterbitkan.
                        </p>
                        <p>
                            Hingga saat ini, UIC Press terus berkembang melayani ratusan penulis akademis untuk mendaftarkan International Standard Book Number (ISBN) resmi, mendesain sampul orisinal, serta mencetak karya terbaik dengan teknologi terkini yang siap bersaing di pasar nasional.
                        </p>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: VISI & MISI -->
            <section class="bg-gray-50 border border-gray-100 rounded-3xl p-8 sm:p-12 space-y-8">
                <div class="text-center max-w-xl mx-auto">
                    <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Visi & Misi</h2>
                    <div class="w-12 h-1 bg-emerald-600 mx-auto mt-3 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <!-- Vision Card -->
                    <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <h3 class="text-xl font-bold text-gray-950">Visi Kami</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify">
                            Menjadi penerbit universitas yang unggul, berintegritas, dan inovatif di tingkat nasional dalam melahirkan publikasi ilmiah serta edukatif yang berkontribusi nyata bagi perkembangan peradaban masyarakat berlandaskan nilai-nilai luhur keislaman dan ilmu pengetahuan.
                        </p>
                    </div>

                    <!-- Mission Card -->
                    <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                </svg>
                            </span>
                            <h3 class="text-xl font-bold text-gray-950">Misi Kami</h3>
                        </div>
                        <ul class="space-y-3.5 text-gray-600 text-sm leading-relaxed text-justify list-disc list-inside">
                            <li>Memfasilitasi seluruh civitas akademika Universitas Ibnu Chaldun dan akademisi luar dalam menerbitkan buku ajar, monograf, dan referensi ilmiah secara profesional.</li>
                            <li>Menyelenggarakan proses editorial yang tepercaya untuk mempertahankan kualitas materi keilmuan naskah yang diterbitkan.</li>
                            <li>Mengembangkan jejaring distribusi secara digital maupun fisik di kancah nasional untuk mempermudah akses karya akademis ke masyarakat luas.</li>
                            <li>Mendukung peningkatan kapasitas literasi dan budaya penulisan ilmiah melalui pelatihan serta bimbingan kepenulisan berkala.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: KAMPUS KAMI -->
            <section class="space-y-10">
                <div class="text-center max-w-xl mx-auto">
                    <h2 class="text-3xl font-extrabold text-gray-950 tracking-tight">Kampus Kami</h2>
                    <div class="w-12 h-1 bg-emerald-600 mx-auto mt-3 rounded-full"></div>
                    <p class="text-gray-500 mt-4">Sekilas lingkungan pembelajaran dan riset modern yang menunjang ide-ide hebat di Universitas Ibnu Chaldun.</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <!-- Photo 1 -->
                    <div class="group relative overflow-hidden rounded-2xl aspect-[4/3] border border-gray-100 shadow-sm">
                        <img src="{{ asset('images/campus_library.png') }}" alt="Gedung Perpustakaan" class="w-full h-full object-cover transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <h4 class="font-bold text-sm">Gedung Perpustakaan</h4>
                                <p class="text-[10px] text-gray-200">Pusat Literatur & Riset Utama</p>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 2 -->
                    <div class="group relative overflow-hidden rounded-2xl aspect-[4/3] border border-gray-100 shadow-sm">
                        <img src="{{ asset('images/student_study_space.png') }}" alt="Ruang Kolaborasi" class="w-full h-full object-cover transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <h4 class="font-bold text-sm">Ruang Kolaborasi</h4>
                                <p class="text-[10px] text-gray-200">Area Diskusi dan Kerja Kelompok Mahasiswa</p>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 3 -->
                    <div class="group relative overflow-hidden rounded-2xl aspect-[4/3] border border-gray-100 shadow-sm">
                        <img src="{{ asset('images/campus_facade.png') }}" alt="Taman Kampus" class="w-full h-full object-cover transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <h4 class="font-bold text-sm">Taman Kampus</h4>
                                <p class="text-[10px] text-gray-200">Selasar Terbuka yang Asri & Nyaman</p>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 4 (Alternate layout/view of library) -->
                    <div class="group relative overflow-hidden rounded-2xl aspect-[4/3] border border-gray-100 shadow-sm">
                        <img src="{{ asset('images/campus_library.png') }}" alt="Ruang Baca" class="w-full h-full object-cover filter brightness-90 contrast-105 transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <h4 class="font-bold text-sm">Ruang Baca Mandiri</h4>
                                <p class="text-[10px] text-gray-200">Fokus Penelaahan Literatur & Jurnal</p>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 5 (Alternate view of study space) -->
                    <div class="group relative overflow-hidden rounded-2xl aspect-[4/3] border border-gray-100 shadow-sm">
                        <img src="{{ asset('images/student_study_space.png') }}" alt="Pusat Inkubasi" class="w-full h-full object-cover filter saturate-105 transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <h4 class="font-bold text-sm">Pusat Inkubasi Ide</h4>
                                <p class="text-[10px] text-gray-200">Tempat Lahirnya Konsep Penelitian Besar</p>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 6 (Alternate view of facade) -->
                    <div class="group relative overflow-hidden rounded-2xl aspect-[4/3] border border-gray-100 shadow-sm">
                        <img src="{{ asset('images/campus_facade.png') }}" alt="Gedung Rektorat" class="w-full h-full object-cover filter brightness-95 transform scale-100 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <h4 class="font-bold text-sm">Gedung Akademis Utama</h4>
                                <p class="text-[10px] text-gray-200">Pusat Kegiatan Belajar Mengajar Terpadu</p>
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
        </script>
    </body>
</html>
