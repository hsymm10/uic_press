<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panduan Penerbitan | UIC Press</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:'Plus Jakarta Sans',sans-serif;}</style>
</head>
<body class="bg-[#FCFDFD] text-gray-800 min-h-screen flex flex-col antialiased">
@php $baseUrl = str_replace('/index.php', '', url('/')); @endphp

<!-- HEADER -->
<header class="sticky top-0 z-[100] bg-white/85 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="{{ $baseUrl }}" class="flex items-center gap-3" style="text-decoration:none">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-emerald-600/20">U</div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-gray-950">UIC Press</span>
                    <span class="text-xs block text-gray-500 font-semibold tracking-wider uppercase">Penerbitan & Percetakan</span>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ $baseUrl }}" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors">Beranda</a>
                <a href="{{ $baseUrl }}/index.php/tentang-kami" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors">Tentang Kami</a>
                <a href="{{ $baseUrl }}/index.php/layanan" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors">Layanan</a>
                <a href="{{ $baseUrl }}/index.php/panduan" class="text-[15px] font-bold text-emerald-600 relative after:content-[''] after:absolute after:bottom-[-6px] after:left-0 after:w-full after:h-0.5 after:bg-emerald-600 after:rounded-full">Panduan</a>
                <a href="{{ $baseUrl }}/index.php/pantau-progres" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors">Pantau Progres</a>
                <a href="{{ $baseUrl }}/index.php/kontak" class="text-[15px] font-medium text-gray-600 hover:text-emerald-600 transition-colors">Kontak Kami</a>
            </nav>
            <a href="{{ $baseUrl }}/#penerbitan-wizard" class="hidden md:inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-[14px] shadow-lg shadow-emerald-600/10 hover:bg-emerald-700 transition-all">
                Terbitkan Buku
            </a>
        </div>
    </div>
</header>

<main class="flex-1">
    <!-- HERO -->
    <section class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-500 py-20 text-white text-center">
        <div class="max-w-3xl mx-auto px-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 text-white text-xs font-bold uppercase tracking-wider mb-4">
                <iconify-icon icon="fluent:book-open-24-regular"></iconify-icon> Panduan Resmi
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">Cara Menerbitkan Buku<br>di UIC Press</h1>
            <p class="text-emerald-100 text-base leading-relaxed max-w-xl mx-auto">Panduan lengkap langkah demi langkah dari persiapan naskah hingga buku Anda siap di tangan. Ikuti SOP ini untuk pengalaman penerbitan yang lancar.</p>
        </div>
    </section>

    <!-- STEPS -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-extrabold text-gray-900">5 Tahap Proses Penerbitan</h2>
                <p class="text-gray-500 mt-2">Setiap tahap dirancang untuk memastikan kualitas dan kelegalitasan buku Anda.</p>
            </div>

            @php
            $steps = [
                ['fluent:document-add-24-regular','#059669','Persiapan & Pendaftaran Naskah','Tahap 1 · 1–2 Hari',
                    'Sebelum mendaftar, pastikan naskah Anda sudah memenuhi standar berikut:',
                    ['Naskah minimal 60 halaman isi (tidak termasuk cover & daftar isi)', 'Format Word (.docx) dengan font Times New Roman 12pt, spasi 1,5', 'Margin: Atas 3cm, Bawah 3cm, Kiri 4cm, Kanan 3cm', 'Sertakan abstrak, daftar isi, dan daftar pustaka'],
                    'Setelah siap, isi formulir pendaftaran di halaman utama dan pilih paket yang sesuai.'],
                ['fluent:money-24-regular','#3b82f6','Pembayaran & Konfirmasi','Tahap 2 · 1–3 Hari',
                    'Setelah formulir terkirim:',
                    ['Admin akan menghubungi Anda via email/WhatsApp dalam 1×24 jam', 'Anda akan menerima nomor invoice dan instruksi pembayaran', 'Lakukan pembayaran melalui Virtual Account atau QRIS', 'Kirim bukti pembayaran via WhatsApp ke nomor admin'],
                    'Setelah pembayaran terkonfirmasi, naskah Anda akan masuk ke antrian produksi.'],
                ['fluent:edit-24-regular','#8b5cf6','Editing, Layout & Desain Cover','Tahap 3 · 3–4 Minggu',
                    'Tim editorial kami akan mengerjakan:',
                    ['Review & penyuntingan bahasa (ejaan, tanda baca, konsistensi)', 'Penataan layout isi buku sesuai standar penerbitan akademik', 'Perancangan desain cover oleh desainer grafis profesional', 'Proofread akhir sebelum naik cetak'],
                    'Anda akan diminta menyetujui desain cover dan layout sebelum ke tahap selanjutnya.'],
                ['fluent:certificate-24-regular','#f59e0b','Pengurusan ISBN & HaKI','Tahap 4 · 1–2 Minggu',
                    'UIC Press akan mengurus:',
                    ['Pendaftaran ISBN ke Perpustakaan Nasional Republik Indonesia', 'Pencantuman barcode ISBN di cover belakang buku', 'Sertifikat Hak Kekayaan Intelektual (opsional, sesuai paket)', 'Legal deposit ke Perpusnas RI'],
                    'Proses ISBN membutuhkan waktu 5–10 hari kerja tergantung antrian Perpusnas.'],
                ['fluent:box-24-regular','#10b981','Cetak & Pengiriman','Tahap 5 · 2–3 Minggu',
                    'Tahap akhir proses penerbitan:',
                    ['File siap cetak dikirim ke unit produksi percetakan instansi', 'Proses cetak dan penjilidan sesuai spesifikasi yang dipilih', 'Quality control sebelum pengemasan', 'Pengiriman ke alamat Anda via ekspedisi atau ambil langsung di kantor'],
                    'Anda akan mendapatkan notifikasi beserta nomor resi pengiriman via WhatsApp.'],
            ];
            @endphp

            <div class="relative">
                <!-- Timeline line -->
                <div class="absolute left-6 top-10 bottom-10 w-0.5 bg-gradient-to-b from-emerald-400 to-teal-400 hidden md:block"></div>

                <div class="space-y-10">
                @foreach($steps as $i => $s)
                <div class="relative flex gap-6 md:gap-10">
                    <!-- Step Dot -->
                    <div class="flex-shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg z-10" style="background:{{ $s[1] }}1A;border:2px solid {{ $s[1] }}">
                        <iconify-icon icon="{{ $s[0] }}" style="font-size:22px;color:{{ $s[1] }}"></iconify-icon>
                    </div>
                    <!-- Content -->
                    <div class="flex-1 pb-2">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <h3 class="text-lg font-extrabold text-gray-900">{{ $s[2] }}</h3>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full" style="background:{{ $s[1] }}15;color:{{ $s[1] }}">{{ $s[3] }}</span>
                        </div>
                        <p class="text-sm text-gray-500 mb-3">{{ $s[4] }}</p>
                        <ul class="space-y-1.5 mb-4">
                            @foreach($s[5] as $item)
                            <li class="flex items-start gap-2 text-sm text-gray-600">
                                <iconify-icon icon="fluent:checkmark-circle-16-filled" style="font-size:16px;color:#10b981;flex-shrink:0;margin-top:1px"></iconify-icon>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                        <div class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-3">
                            <p class="text-xs text-gray-500 leading-relaxed"><iconify-icon icon="fluent:info-16-regular" style="font-size:14px;color:#94a3b8;vertical-align:middle;margin-right:4px"></iconify-icon>{{ $s[6] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- TEMPLATE DOWNLOAD CTA -->
    <section class="py-16 bg-gradient-to-r from-emerald-600 to-teal-500">
        <div class="max-w-4xl mx-auto px-4 text-center text-white">
            <iconify-icon icon="fluent:document-arrow-down-24-regular" style="font-size:40px;margin-bottom:12px;display:block;margin-left:auto;margin-right:auto"></iconify-icon>
            <h2 class="text-2xl font-extrabold mb-2">Unduh Template Naskah Resmi</h2>
            <p class="text-emerald-100 text-sm mb-6 max-w-md mx-auto">Gunakan template Word resmi UIC Press agar naskah Anda langsung sesuai standar dan mempercepat proses editorial.</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="#" onclick="alert('Template naskah akan segera tersedia untuk diunduh.')" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-emerald-700 font-bold rounded-xl hover:bg-emerald-50 transition-all shadow-lg">
                    <iconify-icon icon="fluent:document-word-24-regular" style="font-size:20px"></iconify-icon> Download Template (.docx)
                </a>
                <a href="{{ $baseUrl }}/#penerbitan-wizard" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-800 text-white font-bold rounded-xl hover:bg-emerald-900 transition-all">
                    <iconify-icon icon="fluent:rocket-24-regular" style="font-size:20px"></iconify-icon> Daftar Sekarang
                </a>
            </div>
        </div>
    </section>
</main>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-sm font-semibold">&copy; {{ date('Y') }} UIC Press. Semua Hak Cipta Dilindungi.</p>
        <p class="text-xs mt-2 text-gray-500">Gedung Rektorat Lt. 2, Universitas Ibnu Chaldun Jakarta.</p>
    </div>
</footer>
</body>
</html>
