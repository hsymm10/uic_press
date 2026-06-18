@extends('admin.layout')

@section('title','Pesanan Masuk')
@section('page-title','Pesanan Masuk')
@section('page-desc','Semua pesanan penerbitan buku dari website UIC Press')

@php
    $baseUrl = str_replace('/index.php','',url('/'));
    $path = storage_path('app/orders.json');
    $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
    $total = count($orders);
    $lunas = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'LUNAS'));
    $pending = $total - $lunas;
@endphp

@section('content')

{{-- ── Stats Bar ── --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px">
    <div class="stat-card green card-hover">
        <div style="font-size:11px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Total Pesanan</div>
        <div style="font-size:30px;font-weight:900;color:#064e3b;line-height:1">{{ $total }}</div>
        <div style="font-size:11px;color:#6ee7b7;margin-top:4px">Semua waktu</div>
    </div>
    <div class="stat-card blue card-hover">
        <div style="font-size:11px;font-weight:700;color:#1d4ed8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Lunas</div>
        <div style="font-size:30px;font-weight:900;color:#1e3a8a;line-height:1">{{ $lunas }}</div>
        <div style="font-size:11px;color:#93c5fd;margin-top:4px">Pembayaran sukses</div>
    </div>
    <div class="stat-card amber card-hover">
        <div style="font-size:11px;font-weight:700;color:#b45309;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Pending</div>
        <div style="font-size:30px;font-weight:900;color:#78350f;line-height:1">{{ $pending }}</div>
        <div style="font-size:11px;color:#fcd34d;margin-top:4px">Menunggu konfirmasi</div>
    </div>
    <div class="stat-card purple card-hover">
        <div style="font-size:11px;font-weight:700;color:#7c3aed;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Total Nilai</div>
        @php
            $totalNilai = 0;
            foreach($orders as $o){
                $n = preg_replace('/[^0-9]/','',$o['total'] ?? '0');
                $totalNilai += (int)$n;
            }
        @endphp
        <div style="font-size:20px;font-weight:900;color:#4c1d95;line-height:1">Rp {{ number_format($totalNilai,0,',','.') }}</div>
        <div style="font-size:11px;color:#c4b5fd;margin-top:4px">Estimasi pendapatan</div>
    </div>
</div>

{{-- ── Toolbar ── --}}
<div class="card" style="padding:16px 20px;margin-bottom:16px;display:flex;flex-wrap:wrap;align-items:center;gap:12px">
    <div class="input" style="display:flex;align-items:center;flex:1;min-width:220px;max-width:360px;padding:0 12px">
        <iconify-icon icon="fluent:search-16-regular" style="color:#94a3b8;margin-right:8px"></iconify-icon>
        <input type="text" id="search-orders" placeholder="Cari nama, judul, no invoice..." style="border:none;outline:none;background:transparent;width:100%" oninput="filterOrders()">
    </div>
    <select id="filter-status" class="input" style="width:160px" onchange="filterOrders()">
        <option value="">Semua Status</option>
        <option value="LUNAS">Lunas</option>
        <option value="PENDING">Pending</option>
    </select>
    <select id="filter-paket" class="input" style="width:180px" onchange="filterOrders()">
        <option value="">Semua Paket</option>
        <option value="Indie">Indie Package</option>
        <option value="Standard">Standard Package</option>
        <option value="Premium">Premium Package</option>
    </select>
    <div style="margin-left:auto;display:flex;gap:10px">
        <a href="{{ $baseUrl }}/index.php/admin/orders/export" class="btn btn-outline btn-sm">
            <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download Excel
        </a>
        <button onclick="window.location.reload()" class="btn btn-outline btn-sm">
            <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Refresh
        </button>
    </div>
</div>

{{-- ── Table ── --}}
<div class="card" style="overflow:hidden">
    @if(count($orders) === 0)
    <div style="padding:80px 24px;text-align:center">
        <div style="width:72px;height:72px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
            <svg style="width:32px;height:32px;color:#86efac" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
        </div>
        <p style="font-weight:700;color:#374151;font-size:15px">Belum Ada Pesanan</p>
        <p style="color:#9ca3af;font-size:13px;margin-top:4px">Pesanan dari wizard di halaman utama akan muncul di sini secara otomatis.</p>
        <a href="{{ $baseUrl }}" target="_blank" class="btn btn-primary" style="margin-top:16px;display:inline-flex">Buka Halaman Utama →</a>
    </div>
    @else
    <div style="overflow-x:auto">
        <table id="orders-table">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>No Invoice</th>
                    <th>Penulis</th>
                    <th>Judul Buku</th>
                    <th>Paket</th>
                    <th>Progres</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody id="orders-tbody">
            @foreach($orders as $i => $o)
            <tr data-nama="{{ strtolower($o['nama'] ?? '') }}" data-judul="{{ strtolower($o['judul'] ?? '') }}" data-invoice="{{ strtolower($o['invoice_no'] ?? '') }}" data-status="{{ $o['status'] ?? '' }}" data-paket="{{ $o['paket'] ?? '' }}">
                <td style="color:#94a3b8;font-size:12px;font-weight:700">{{ $i+1 }}</td>
                <td>
                    <span style="font-family:monospace;font-size:11.5px;font-weight:700;color:#059669;background:#f0fdf4;padding:3px 8px;border-radius:6px">
                        {{ $o['invoice_no'] ?? '-' }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;flex-shrink:0">
                            {{ strtoupper(substr($o['nama'] ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;color:#1e293b;font-size:13px">{{ $o['nama'] ?? '-' }}</div>
                            <div style="font-size:11px;color:#94a3b8">{{ $o['email'] ?? '-' }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="font-weight:600;color:#1e293b;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $o['judul'] ?? '' }}">{{ $o['judul'] ?? '-' }}</div>
                    <div style="font-size:11px;color:#94a3b8">{{ $o['kategori'] ?? '' }}</div>
                </td>
                <td>
                    @php $paket = $o['paket'] ?? '-'; @endphp
                    @if(str_contains(strtolower($paket),'premium'))
                        <span class="badge badge-blue" style="display:inline-flex;align-items:center;gap:4px">
                            <iconify-icon icon="fluent:star-16-filled" style="color:#eab308;font-size:12px"></iconify-icon>
                            {{ $paket }}
                        </span>
                    @elseif(str_contains(strtolower($paket),'standard'))
                        <span class="badge badge-slate">{{ $paket }}</span>
                    @else
                        <span class="badge" style="background:#f0fdf4;color:#166534">{{ $paket }}</span>
                    @endif
                </td>
                <td>
                    @php
                        $step = (int)($o['progress_step'] ?? 1);
                        $percent = $step * 20;
                        $stageNames = [1 => 'Review', 2 => 'Editing', 3 => 'ISBN', 4 => 'Cetak', 5 => 'Selesai'];
                        $stageName = $stageNames[$step] ?? 'Review';
                    @endphp
                    <div style="width:80px">
                        <div style="display:flex;justify-content:space-between;font-size:10px;margin-bottom:2px;font-weight:700;color:#475569">
                            <span>{{ $stageName }}</span>
                            <span>{{ $percent }}%</span>
                        </div>
                        <div style="height:5px;background:#e2e8f0;border-radius:999px;overflow:hidden">
                            <div style="width:{{ $percent }}%;height:100%;background:#10b981;border-radius:999px"></div>
                        </div>
                    </div>
                </td>
                <td style="font-weight:700;color:#1e293b">{{ $o['total'] ?? '-' }}</td>
                <td style="font-size:12px;color:#64748b">{{ $o['metode'] ?? '-' }}</td>
                <td style="font-size:12px;color:#64748b;white-space:nowrap">{{ isset($o['tanggal']) ? date('d M Y', strtotime($o['tanggal'])) : '-' }}</td>
                <td>
                    @if(($o['status'] ?? '') === 'LUNAS')
                        <span class="badge badge-green" style="display:inline-flex;align-items:center;gap:4px">
                            <iconify-icon icon="fluent:checkmark-circle-16-filled" style="font-size:12px"></iconify-icon>
                            LUNAS
                        </span>
                    @else
                        <span class="badge badge-amber" style="display:inline-flex;align-items:center;gap:4px">
                            <iconify-icon icon="fluent:clock-16-filled" style="font-size:12px"></iconify-icon>
                            PENDING
                        </span>
                    @endif
                </td>
                <td style="text-align:right">
                    <button onclick="showDetail({{ $i }})" class="btn btn-outline btn-sm" style="gap:5px">
                        <svg style="width:13px;height:13px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Detail
                    </button>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between">
        <span style="font-size:12px;color:#94a3b8">Total <strong style="color:#1e293b">{{ $total }}</strong> pesanan</span>
        <span style="font-size:12px;color:#94a3b8" id="filter-info"></span>
    </div>
    @endif
</div>

{{-- ── Detail Modal ── --}}
<div id="detail-modal" style="display:none;position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px">
    <div style="background:#fff;border-radius:20px;width:100%;max-width:580px;max-height:90vh;overflow-y:auto;box-shadow:0 25px 60px rgba(0,0,0,.2)">
        <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-weight:800;font-size:16px;color:#0f172a">Detail Pesanan</div>
                <div id="modal-invoice" style="font-size:11px;color:#94a3b8;margin-top:2px"></div>
            </div>
            <button onclick="closeDetail()" style="width:32px;height:32px;border-radius:8px;border:1.5px solid #e2e8f0;background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center">
                <svg style="width:16px;height:16px;color:#64748b" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="modal-content" style="padding:24px"></div>
    </div>
</div>

@php
$ordersJson = json_encode($orders);
@endphp

@push('scripts')
<script>
const allOrders = @json($orders);

function filterOrders(){
    const q = document.getElementById('search-orders').value.toLowerCase();
    const st = document.getElementById('filter-status').value;
    const pk = document.getElementById('filter-paket').value.toLowerCase();
    let count = 0;
    document.querySelectorAll('#orders-tbody tr').forEach(tr => {
        const matchQ = !q || tr.dataset.nama.includes(q) || tr.dataset.judul.includes(q) || tr.dataset.invoice.includes(q);
        const matchS = !st || tr.dataset.status === st;
        const matchP = !pk || tr.dataset.paket.toLowerCase().includes(pk);
        const show = matchQ && matchS && matchP;
        tr.style.display = show ? '' : 'none';
        if(show) count++;
    });
    const fi = document.getElementById('filter-info');
    if(fi) fi.textContent = q || st || pk ? `Menampilkan ${count} hasil` : '';
}

function showDetail(idx){
    const o = allOrders[idx];
    if(!o) return;
    document.getElementById('modal-invoice').textContent = o.invoice_no || '-';
    
    const currentStep = parseInt(o.progress_step || 1);
    const currentNote = o.progress_note || '';

    document.getElementById('modal-content').innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px">
            ${field('Nama Penulis', o.nama)}
            ${field('Kontak', o.kontak)}
            ${field('Email', o.email)}
            ${field('Tanggal', o.tanggal ? new Date(o.tanggal).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'}) : '-')}
        </div>
        <div style="background:#f8fafc;border-radius:12px;padding:16px;margin-bottom:16px">
            <div style="font-size:11px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px">Detail Buku</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                ${field('Judul',o.judul,'full')}
                ${field('Kategori',o.kategori)}
                ${field('Format',o.format)}
                ${field('Ukuran',o.ukuran)}
                ${field('Kertas Isi',o.kertas)}
                ${field('Jenis Cetak',o.cetak)}
                ${field('Cover',o.cover)}
                ${field('Paket',o.paket)}
            </div>
        </div>

        <!-- Update Progress Section -->
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:16px">
            <div style="font-size:11px;font-weight:700;color:#3b82f6;text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px;display:flex;align-items:center;gap:6px">
                <iconify-icon icon="fluent:status-24-regular" style="font-size:16px"></iconify-icon>
                Pembaruan Progres Penerbitan
            </div>
            <div style="display:flex;flex-direction:column;gap:10px">
                <div>
                    <label style="display:block;font-size:11px;font-weight:700;color:#475569;margin-bottom:4px">Tahap Sekarang</label>
                    <select id="edit-progress-step" class="input" style="padding:6px 10px;font-size:13px">
                        <option value="1" ${currentStep === 1 ? 'selected' : ''}>Tahap 1: Review Naskah (20%)</option>
                        <option value="2" ${currentStep === 2 ? 'selected' : ''}>Tahap 2: Editing & Layout (40%)</option>
                        <option value="3" ${currentStep === 3 ? 'selected' : ''}>Tahap 3: Pengurusan ISBN (60%)</option>
                        <option value="4" ${currentStep === 4 ? 'selected' : ''}>Tahap 4: Proses Cetak Fisik (80%)</option>
                        <option value="5" ${currentStep === 5 ? 'selected' : ''}>Tahap 5: Penerbitan Selesai / Dikirim (100%)</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:700;color:#475569;margin-bottom:4px">Catatan Progres</label>
                    <textarea id="edit-progress-note" class="input" style="height:60px;resize:none;padding:8px;font-size:12.5px" placeholder="Tulis update pengerjaan buku...">${currentNote}</textarea>
                </div>
                <div style="display:flex;justify-content:flex-end">
                    <button class="btn btn-primary btn-sm" onclick="saveProgress('${o.invoice_no}', ${idx})">Update Progres</button>
                </div>
            </div>
        </div>

        <div style="background:#f0fdf4;border:1px solid #a7f3d0;border-radius:12px;padding:16px;display:flex;justify-content:space-between;align-items:center">
            <div>
                <div style="font-size:11px;color:#059669;font-weight:700">Total Tagihan</div>
                <div style="font-size:22px;font-weight:900;color:#064e3b">${o.total || '-'}</div>
            </div>
            <div style="text-align:right">
                <div style="font-size:11px;color:#059669;font-weight:700">Status</div>
                <div style="font-size:16px;font-weight:800;color:${o.status==='LUNAS'?'#059669':'#d97706'}">${o.status || '-'}</div>
                <div style="font-size:11px;color:#94a3b8;margin-top:2px">${o.metode || '-'}</div>
            </div>
        </div>
    `;
    document.getElementById('detail-modal').style.display = 'flex';
}

async function saveProgress(inv, idx) {
    const step = document.getElementById('edit-progress-step').value;
    const note = document.getElementById('edit-progress-note').value.trim();
    
    try {
        const res = await fetch('{{ $baseUrl }}/index.php/admin/orders/update-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({
                invoice_no: inv,
                progress_step: step,
                progress_note: note
            })
        });
        
        if (res.ok) {
            alert('Progres penerbitan buku berhasil diperbarui!');
            
            // Update local object data
            allOrders[idx].progress_step = parseInt(step);
            allOrders[idx].progress_note = note;
            
            closeDetail();
            window.location.reload(); // Reload to refresh table bars
        } else {
            const err = await res.json();
            alert('Gagal update: ' + (err.message || 'Kesalahan Server'));
        }
    } catch(e) {
        alert('Terjadi kesalahan jaringan saat memperbarui progres.');
    }
}

function field(label, val, span=''){
    return `<div ${span?'style="grid-column:1/-1"':''}>
        <div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:3px">${label}</div>
        <div style="font-size:13.5px;font-weight:600;color:#1e293b">${val || '-'}</div>
    </div>`;
}
function closeDetail(){
    document.getElementById('detail-modal').style.display = 'none';
}
document.getElementById('detail-modal').addEventListener('click', function(e){
    if(e.target === this) closeDetail();
});
</script>
@endpush
@endsection
