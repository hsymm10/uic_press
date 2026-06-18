<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pantau Progres Penerbitan | UIC Press</title>
        
        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
        <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>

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
            .timeline-dot {
                position: relative;
                z-index: 10;
            }
            .timeline-line {
                position: absolute;
                top: 24px;
                bottom: -24px;
                left: 15px;
                width: 3px;
                background-color: #e2e8f0;
                z-index: 1;
            }
            .timeline-line.active {
                background-color: #10b981;
            }
            @keyframes pulse {
                0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
                70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
                100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
            }
            .dot-pulse {
                animation: pulse 2s infinite;
            }
        </style>
    </head>
    <body class="bg-[#FCFDFD] text-gray-800 min-h-screen flex flex-col antialiased">
        @php
            $baseUrl = str_replace('/index.php', '', url('/'));
            $query = request()->get('invoice');
            $order = null;
            if ($query) {
                $path = storage_path('app/orders.json');
                $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
                foreach ($orders as $o) {
                    if (strtolower($o['invoice_no'] ?? '') === strtolower(trim($query))) {
                        $order = $o;
                        break;
                    }
                }
            }
        @endphp

        <!-- HEADER / NAVIGATION -->
        <header class="sticky top-0 z-[100] bg-white/85 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Brand Logo -->
                    <a href="{{ $baseUrl }}" class="flex items-center gap-3 decoration-none" style="text-decoration:none">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-emerald-600/20">
                            U
                        </div>
                        <div>
                            <span class="text-xl font-bold tracking-tight text-gray-950">UIC Press</span>
                            <span class="text-xs block text-gray-500 font-semibold tracking-wider uppercase">Penerbitan & Percetakan</span>
                        </div>
                    </a>

                    <!-- Desktop Menu -->
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="{{ $baseUrl }}" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Beranda</a>
                        <a href="{{ $baseUrl }}/index.php/tentang-kami" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Tentang Kami</a>
                        <a href="{{ $baseUrl }}/index.php/layanan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Layanan</a>
                        <a href="{{ $baseUrl }}/index.php/panduan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Panduan</a>
                        <a href="{{ $baseUrl }}/index.php/pantau-progres" class="text-[15px] font-bold text-emerald-600 transition-colors duration-200 relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Pantau Progres</a>
                        <a href="{{ $baseUrl }}/index.php/kontak" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors duration-200">Kontak Kami</a>
                    </nav>

                    <!-- Action Button -->
                    <div class="hidden md:flex items-center gap-4">
                        <a href="{{ $baseUrl }}/index.php/cari-buku" class="p-2.5 rounded-xl text-gray-600 hover:text-emerald-600 hover:bg-gray-50 transition-all duration-200" title="Cari Buku">
                            <iconify-icon icon="fluent:search-24-regular" style="font-size:20px"></iconify-icon>
                        </a>
                        <a href="{{ $baseUrl }}/#penerbitan-wizard" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-[14px] shadow-lg shadow-emerald-600/10 hover:bg-emerald-700 hover:shadow-emerald-600/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                            Terbitkan Buku
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="flex-1 py-12 md:py-20 bg-gradient-to-b from-emerald-50/20 via-transparent to-transparent">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Heading -->
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-4">
                        <iconify-icon icon="fluent:status-20-filled"></iconify-icon>
                        Order Tracking System
                    </span>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight mb-3">
                        Pantau Progres Penerbitan Anda
                    </h1>
                    <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                        Masukkan nomor invoice pendaftaran Anda untuk melihat tahapan pengerjaan naskah secara real-time.
                    </p>
                </div>

                <!-- Search Form -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xl shadow-emerald-950/5 p-6 mb-8">
                    <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <iconify-icon icon="fluent:document-search-20-regular" style="font-size:22px"></iconify-icon>
                            </div>
                            <input type="text" name="invoice" value="{{ $query }}" placeholder="Contoh: INV-UIC-2026-10492" required
                                   class="block w-full pl-12 pr-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-[15px] transition-all duration-200">
                        </div>
                        <button type="submit"
                                class="inline-flex items-center justify-center px-7 py-3.5 border border-transparent rounded-xl bg-emerald-600 text-white font-bold text-[15px] hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-150">
                            Cari Pesanan
                        </button>
                    </form>
                </div>

                @if($query)
                    @if($order)
                        <!-- Order Found -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <!-- Left Info Card -->
                            <div class="md:col-span-1 flex flex-col gap-6">
                                <div class="bg-white rounded-2xl border border-gray-100 shadow-md p-6">
                                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Informasi Buku</h3>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">No. Invoice</span>
                                            <span class="text-sm font-bold text-emerald-600 font-mono bg-emerald-50 px-2 py-0.5 rounded">{{ $order['invoice_no'] }}</span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Judul Buku</span>
                                            <span class="text-sm font-bold text-gray-800 leading-snug block">{{ $order['judul'] }}</span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Penulis</span>
                                            <span class="text-sm font-semibold text-gray-700 block">{{ $order['nama'] }}</span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Kategori / Paket</span>
                                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full inline-block mt-1">{{ $order['kategori'] }}</span>
                                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full inline-block mt-1">{{ $order['paket'] }}</span>
                                        </div>
                                        <div class="pt-4 border-t border-gray-100">
                                            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Status Pembayaran</span>
                                            @if(($order['status'] ?? '') === 'LUNAS')
                                                <span class="inline-flex items-center gap-1 mt-1 text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                                    <iconify-icon icon="fluent:checkmark-circle-16-filled"></iconify-icon> LUNAS
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 mt-1 text-xs font-bold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full">
                                                    <iconify-icon icon="fluent:clock-16-filled"></iconify-icon> PENDING
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Timeline Card -->
                            <div class="md:col-span-2">
                                <div class="bg-white rounded-2xl border border-gray-100 shadow-md p-6 md:p-8">
                                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-6">Timeline Progres</h3>

                                    <div class="relative space-y-8">
                                        @php
                                            $currentStep = (int)($order['progress_step'] ?? 1);
                                            $stages = [
                                                1 => ['Review Naskah', 'Pemeriksaan administratif, format, dan kelayakan isi naskah oleh redaksi.'],
                                                2 => ['Editing & Layout', 'Penyuntingan bahasa, pembetulan ejaan, serta penataan cover dan isi buku.'],
                                                3 => ['Pengurusan ISBN', 'Pengajuan pencatatan nomor standar buku internasional (ISBN) ke Perpustakaan Nasional RI.'],
                                                4 => ['Proses Cetak Fisik', 'Proses pencetakan buku di unit produksi percetakan instansi.'],
                                                5 => ['Penerbitan Selesai', 'Buku telah selesai diterbitkan & siap untuk dikirimkan atau diambil.'],
                                            ];
                                        @endphp

                                        @foreach($stages as $stepNum => $stage)
                                            @php
                                                $isCompleted = $currentStep > $stepNum;
                                                $isActive = $currentStep === $stepNum;
                                                $isPending = $currentStep < $stepNum;
                                            @endphp
                                            
                                            <div class="flex gap-4 relative">
                                                <!-- Line connector -->
                                                @if($stepNum < 5)
                                                    <div class="timeline-line {{ $isCompleted ? 'active' : '' }}"></div>
                                                @endif

                                                <!-- Step Dot -->
                                                <div class="timeline-dot flex-shrink-0">
                                                    @if($isCompleted)
                                                        <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold shadow-md shadow-emerald-600/20">
                                                            <iconify-icon icon="fluent:checkmark-16-filled" style="font-size:16px"></iconify-icon>
                                                        </div>
                                                    @elseif($isActive)
                                                        <div class="w-8 h-8 rounded-full bg-emerald-100 border-2 border-emerald-600 text-emerald-700 flex items-center justify-center font-bold dot-pulse">
                                                            {{ $stepNum }}
                                                        </div>
                                                    @else
                                                        <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center font-bold">
                                                            {{ $stepNum }}
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Content -->
                                                <div class="flex-1 pb-4">
                                                    <h4 class="text-[15px] font-bold {{ $isActive ? 'text-emerald-700' : ($isPending ? 'text-gray-400' : 'text-gray-800') }}">
                                                        {{ $stage[0] }}
                                                    </h4>
                                                    <p class="text-xs text-gray-400 mt-0.5 leading-relaxed {{ $isPending ? 'opacity-70' : '' }}">
                                                        {{ $stage[1] }}
                                                    </p>

                                                    @if($isActive)
                                                        <!-- Active Note Card -->
                                                        <div class="mt-3 bg-emerald-50/50 border border-emerald-100 rounded-xl p-3.5">
                                                            <div class="flex gap-2">
                                                                <iconify-icon icon="fluent:info-16-filled" class="text-emerald-600 mt-0.5" style="font-size:16px"></iconify-icon>
                                                                <div>
                                                                    <span class="text-xs font-bold text-emerald-800 uppercase block tracking-wider">Update Terbaru</span>
                                                                    <p class="text-xs text-emerald-700 leading-relaxed mt-0.5">{{ $order['progress_note'] ?? 'Dalam pengerjaan' }}</p>
                                                                    <span class="text-[9px] text-emerald-500 font-semibold block mt-1.5">Diperbarui pada: {{ isset($order['progress_updated_at']) ? date('d M Y', strtotime($order['progress_updated_at'])) : '-' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Order Not Found -->
                        <div class="bg-white rounded-2xl border border-gray-150 p-12 text-center max-w-md mx-auto shadow-md">
                            <div class="w-16 h-16 rounded-full bg-rose-50 flex items-center justify-center text-rose-500 mx-auto mb-4">
                                <iconify-icon icon="fluent:warning-24-regular" style="font-size:32px"></iconify-icon>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-1">Invoice Tidak Ditemukan</h3>
                            <p class="text-gray-400 text-xs leading-relaxed mb-6">
                                Nomor invoice <strong class="text-gray-700">"{{ $query }}"</strong> tidak terdaftar dalam sistem kami. Pastikan format penulisan sudah benar.
                            </p>
                            <a href="{{ $baseUrl }}/index.php/pantau-progres" class="inline-flex items-center justify-center px-4 py-2 border border-gray-200 rounded-lg text-xs font-bold text-gray-700 hover:bg-gray-50 transition-all duration-150">
                                Coba Lagi
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </main>

        <!-- FOOTER -->
        <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-sm font-semibold">&copy; {{ date('Y') }} UIC Press. Semua Hak Cipta Dilindungi.</p>
                <p class="text-xs mt-2 text-gray-500">Gedung Rektorat Lt. 2, Universitas Ibnu Chaldun Jakarta.</p>
            </div>
        </footer>
    </body>
</html>
