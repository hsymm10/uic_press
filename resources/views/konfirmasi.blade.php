<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Berhasil! | UIC Press</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes checkPop { 0%{transform:scale(0) rotate(-45deg);opacity:0} 70%{transform:scale(1.2)} 100%{transform:scale(1);opacity:1} }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes confettiFall { to{transform:translateY(100vh) rotate(720deg);opacity:0} }
        .anim-check { animation: checkPop .6s cubic-bezier(.34,1.56,.64,1) forwards; }
        .anim-1 { animation: fadeUp .5s .1s ease both; }
        .anim-2 { animation: fadeUp .5s .25s ease both; }
        .anim-3 { animation: fadeUp .5s .4s ease both; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-teal-50 flex flex-col">
@php
    $baseUrl = str_replace('/index.php', '', url('/'));
    $invoice = request()->get('invoice', 'INV-UIC-2026-' . rand(10000,99999));
    $nama    = request()->get('nama', 'Penulis');
    $judul   = request()->get('judul', '-');
    $paket   = request()->get('paket', '-');
    $total   = request()->get('total', '-');
@endphp

<div class="fixed inset-0 pointer-events-none overflow-hidden z-0" id="confetti-container"></div>

<main class="flex-1 flex items-center justify-center py-12 px-4 relative z-10">
    <div class="w-full max-w-lg">
        <div class="flex justify-center mb-6">
            <div class="anim-check w-24 h-24 rounded-full bg-emerald-600 flex items-center justify-center shadow-2xl shadow-emerald-600/30">
                <iconify-icon icon="fluent:checkmark-24-filled" style="font-size:48px;color:#fff"></iconify-icon>
            </div>
        </div>

        <div class="text-center mb-8 anim-1">
            <h1 class="text-3xl font-extrabold text-gray-900">Pesanan Berhasil Dibuat!</h1>
            <p class="text-gray-500 mt-2 text-sm">Terima kasih, <strong class="text-gray-700">{{ $nama }}</strong>. Tim UIC Press akan segera menghubungi Anda.</p>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl p-6 mb-4 anim-1">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Ringkasan Pesanan</h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">No. Invoice</span>
                    <span class="font-mono text-sm font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded cursor-pointer" onclick="copyInvoice()">
                        {{ $invoice }} <iconify-icon icon="fluent:copy-16-regular" style="font-size:13px"></iconify-icon>
                    </span>
                </div>
                <div class="h-px bg-gray-50"></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Judul Buku</span><span class="text-sm font-semibold text-gray-800 text-right max-w-[55%]">{{ $judul }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Paket</span><span class="text-sm font-bold text-emerald-700">{{ $paket }}</span></div>
                <div class="flex justify-between"><span class="text-sm text-gray-500">Total</span><span class="text-sm font-extrabold text-gray-900">{{ $total }}</span></div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md p-6 mb-5 anim-2">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Langkah Selanjutnya</h2>
            <div class="space-y-4">
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0"><iconify-icon icon="fluent:mail-24-regular" style="font-size:18px;color:#059669"></iconify-icon></div>
                    <div><p class="text-sm font-bold text-gray-800">Cek email Anda</p><p class="text-xs text-gray-400 mt-0.5">Konfirmasi & detail pembayaran akan kami kirimkan dalam 1×24 jam.</p></div>
                </div>
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0"><iconify-icon icon="fluent:document-text-24-regular" style="font-size:18px;color:#059669"></iconify-icon></div>
                    <div><p class="text-sm font-bold text-gray-800">Kirimkan naskah Anda</p><p class="text-xs text-gray-400 mt-0.5">Kirim naskah .docx ke <strong>penerbitan@uicpress.ac.id</strong> dengan subject nomor invoice.</p></div>
                </div>
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0"><iconify-icon icon="fluent:status-20-regular" style="font-size:18px;color:#059669"></iconify-icon></div>
                    <div><p class="text-sm font-bold text-gray-800">Pantau progres penerbitan</p><p class="text-xs text-gray-400 mt-0.5">Gunakan nomor invoice di halaman Pantau Progres kapan saja.</p></div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-3 anim-3">
            <a href="{{ $baseUrl }}/index.php/pantau-progres?invoice={{ $invoice }}"
               class="flex-1 inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition-all">
                <iconify-icon icon="fluent:status-20-filled"></iconify-icon> Pantau Progres
            </a>
            <a href="{{ $baseUrl }}"
               class="flex-1 inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold text-sm hover:bg-gray-50 transition-all">
                <iconify-icon icon="fluent:home-20-regular"></iconify-icon> Kembali ke Beranda
            </a>
        </div>
        <p class="text-center text-xs text-gray-400 mt-5">Simpan nomor invoice sebagai bukti pendaftaran resmi Anda.</p>
    </div>
</main>

<script>
function copyInvoice() {
    navigator.clipboard.writeText('{{ $invoice }}').then(() => alert('Nomor invoice disalin!'));
}
const colors = ['#10b981','#34d399','#fbbf24','#60a5fa','#f472b6'];
const c = document.getElementById('confetti-container');
for (let i = 0; i < 40; i++) {
    const d = document.createElement('div');
    const s = Math.random()*10+4;
    d.style.cssText=`position:absolute;width:${s}px;height:${s}px;background:${colors[i%5]};border-radius:${Math.random()>.5?'50%':'2px'};left:${Math.random()*100}%;top:-20px;opacity:.7;animation:confettiFall ${Math.random()*3+2}s ${Math.random()*3}s ease-in forwards`;
    c.appendChild(d);
}
</script>
</body>
</html>
