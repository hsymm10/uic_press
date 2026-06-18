@extends('admin.layout')

@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')
@section('page-desc', 'Kelola pesan kontak dari penulis dan pengunjung')

@section('content')
<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px;align-items:start">
    <!-- Message List -->
    <div class="card" style="overflow:hidden">
        <div style="padding:16px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:between">
            <h3 style="font-size:13.5px;font-weight:800;color:#0f172a;margin:0">Semua Pesan</h3>
            <span class="badge badge-green">3 Baru</span>
        </div>
        <div style="display:flex;flex-direction:column" id="message-list-container">
            @foreach([
                ['Dr. Budi Pratama', 'budi.pratama@email.com', 'Konsultasi penerbitan buku', 'Yth. Tim UIC Press,\n\nPerkenalkan, saya Budi Pratama, dosen di Universitas Ibnu Chaldun Jakarta. Saya memiliki naskah buku berjudul "Manajemen Strategis di Era Digital" yang sudah siap untuk diterbitkan.\n\nSaya ingin mengetahui lebih lanjut mengenai prosedur pengajuan naskah, estimasi biaya, dan waktu penerbitan. Apakah ada paket khusus untuk sivitas akademika UIC?\n\nTerima kasih atas perhatiannya.\n\nHormat saya,\nBudi Pratama\nDosen Fakultas Ekonomi UIC', '5 menit lalu', true],
                ['Prof. Sari Dewi', 'sari.dewi@email.com', 'Pertanyaan ISBN & Sertifikat', 'Selamat siang admin UIC Press,\n\nSaya ingin menanyakan proses pengajuan ISBN untuk naskah saya yang baru saja selesai di-review. Apakah sertifikat hak cipta sudah include di dalam pengurusan Standard Package?\n\nTerima kasih atas jawabannya.', '1 jam lalu', true],
                ['Ahmad Yani, M.T.', 'ahmad.yani@email.com', 'Permintaan cetak ulang naskah', 'Halo,\n\nSaya ingin menanyakan estimasi biaya cetak ulang naskah buku kami "Analisis Algoritma dan Struktur Data" sebanyak 50 eksplan. Kami butuh penawaran dalam format PDF.\n\nSalam,\nAhmad Yani', '3 jam lalu', true],
                ['Rina Kusuma', 'rina.kusuma@email.com', 'Tanya harga paket premium', 'Sore,\n\nApakah paket premium bisa dinegosiasikan untuk jumlah cetak yang lebih sedikit (misal 50 eksplan)?\n\nTerima kasih.', '1 hari lalu', false],
                ['Doni Setiawan', 'doni.setiawan@email.com', 'Konfirmasi pengiriman buku fisik', 'Min, buku pesanan dengan invoice #INV-UIC-2026-10490 apakah sudah dikirim? Mohon nomor resi pengirimannya diupdate ya.\n\nNuhun.', '2 hari lalu', false],
            ] as $i => $msg)
            <div class="msg-item" style="padding:14px 16px;border-bottom:1px solid #f1f5f9;cursor:pointer;transition:all .18s;{{ $i === 0 ? 'background:#f0fdf4;border-left:3px solid #059669' : '' }}" 
                 onclick="selectMessage(this, {{ $i }})" 
                 data-sender="{{ $msg[0] }}" 
                 data-email="{{ $msg[1] }}" 
                 data-subject="{{ $msg[2] }}" 
                 data-content="{{ $msg[3] }}" 
                 data-time="{{ $msg[4] }}">
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;flex-shrink:0">
                        {{ strtoupper(substr($msg[0], 0, 1)) }}
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;justify-content:space-between;align-items:center">
                            <span style="font-size:12.5px;font-weight:{{ $msg[5] ? '800' : '600' }};color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $msg[0] }}</span>
                            <span style="font-size:10px;color:#94a3b8;flex-shrink:0">{{ $msg[4] }}</span>
                        </div>
                        <div style="font-size:11.5px;color:#64748b;font-weight:{{ $msg[5] ? '700' : '400' }};overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:2px">{{ $msg[2] }}</div>
                    </div>
                    @if($msg[5])<span class="unread-dot" style="width:6px;height:6px;border-radius:50%;background:#059669;flex-shrink:0"></span>@endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Message Detail Panel -->
    <div class="card" style="display:flex;flex-direction:column;min-height:500px;overflow:hidden">
        <div style="padding:16px 24px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;gap:12px">
            <div id="detail-avatar" style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:16px">B</div>
            <div>
                <div id="detail-sender" style="font-weight:800;color:#0f172a;font-size:14.5px">Dr. Budi Pratama</div>
                <div id="detail-email-time" style="font-size:11px;color:#94a3b8;margin-top:2px">budi.pratama@email.com · 5 menit lalu</div>
            </div>
            <div style="margin-left:auto;display:flex;gap:6px">
                <button class="btn btn-outline btn-sm" onclick="alert('Pesan ditandai selesai!')" style="padding:6px 10px;display:inline-flex;align-items:center" title="Tandai Selesai">
                    <iconify-icon icon="fluent:checkmark-circle-16-regular" style="font-size:16px"></iconify-icon>
                </button>
                <button class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fca5a5;padding:6px 10px;display:inline-flex;align-items:center" onclick="confirm('Hapus pesan ini?')" title="Hapus">
                    <iconify-icon icon="fluent:delete-16-regular" style="font-size:16px"></iconify-icon>
                </button>
            </div>
        </div>
        
        <div style="flex:1;padding:24px">
            <h4 id="detail-subject" style="font-size:15px;font-weight:800;color:#0f172a;margin:0 0 16px">Konsultasi penerbitan buku</h4>
            <div id="detail-content" style="background:#f8fafc;border-radius:12px;padding:20px;font-size:13.5px;color:#334155;line-height:1.6;white-space:pre-line">
                Yth. Tim UIC Press,

                Perkenalkan, saya Budi Pratama, dosen di Universitas Ibnu Chaldun Jakarta. Saya memiliki naskah buku berjudul "Manajemen Strategis di Era Digital" yang sudah siap untuk diterbitkan.

                Saya ingin mengetahui lebih lanjut mengenai prosedur pengajuan naskah, estimasi biaya, dan waktu penerbitan. Apakah ada paket khusus untuk sivitas akademika UIC?

                Terima kasih atas perhatiannya.

                Hormat saya,
                Budi Pratama
                Dosen Fakultas Ekonomi UIC
            </div>
        </div>

        <!-- Reply Area -->
        <div style="padding:16px 24px;border-top:1px solid #e2e8f0;background:#f8fafc">
            <textarea id="reply-text" rows="3" class="input" placeholder="Tulis balasan pesan di sini..." style="resize:none"></textarea>
            <div style="display:flex;justify-content:flex-end;margin-top:10px">
                <button class="btn btn-primary btn-sm" onclick="sendReply()">Kirim Balasan</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function selectMessage(el, idx) {
    // Reset background and borders for all items
    document.querySelectorAll('.msg-item').forEach(item => {
        item.style.background = '';
        item.style.borderLeft = '';
    });
    
    // Set active item style
    el.style.background = '#f0fdf4';
    el.style.borderLeft = '3px solid #059669';
    
    // Remove unread dot if present
    const dot = el.querySelector('.unread-dot');
    if (dot) dot.remove();
    
    // Update preview panel content
    const sender = el.dataset.sender;
    const email = el.dataset.email;
    const subject = el.dataset.subject;
    const content = el.dataset.content;
    const time = el.dataset.time;
    
    document.getElementById('detail-avatar').textContent = sender.charAt(0).toUpperCase();
    document.getElementById('detail-sender').textContent = sender;
    document.getElementById('detail-email-time').textContent = `${email} · ${time}`;
    document.getElementById('detail-subject').textContent = subject;
    document.getElementById('detail-content').textContent = content;
    
    document.getElementById('reply-text').placeholder = `Tulis balasan kepada ${sender}...`;
    document.getElementById('reply-text').value = '';
}

function sendReply() {
    const text = document.getElementById('reply-text').value.trim();
    if (!text) {
        alert('Tulis pesan balasan terlebih dahulu!');
        return;
    }
    alert('Balasan Anda telah dikirimkan ke email tujuan!');
    document.getElementById('reply-text').value = '';
}
</script>
@endpush
@endsection
