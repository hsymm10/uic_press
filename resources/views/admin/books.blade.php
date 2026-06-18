@extends('admin.layout')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-desc', 'Kelola data buku yang diterbitkan UIC Press')

@section('content')
@php $baseUrl = str_replace('/index.php', '', url('/')); @endphp

<div class="card" style="padding:16px 20px;margin-bottom:16px;display:flex;flex-wrap:wrap;align-items:center;gap:12px">
    <div class="input" style="display:flex;align-items:center;flex:1;min-width:220px;max-width:360px;padding:0 12px">
        <iconify-icon icon="fluent:search-16-regular" style="color:#94a3b8;margin-right:8px"></iconify-icon>
        <input type="text" id="search-books" placeholder="Cari judul, penulis, ISBN..." style="border:none;outline:none;background:transparent;width:100%" oninput="filterBooks()">
    </div>
    <select id="filter-kategori" class="input" style="width:180px" onchange="filterBooks()">
        <option value="">Semua Kategori</option>
        <option value="Pendidikan">Pendidikan</option>
        <option value="Hukum">Hukum</option>
        <option value="Ekonomi">Ekonomi</option>
        <option value="Teknologi">Teknologi</option>
        <option value="Psikologi">Psikologi</option>
        <option value="Manajemen">Manajemen</option>
        <option value="Agama">Agama</option>
    </select>
    <a href="{{ $baseUrl }}/index.php/admin/buku/tambah" class="btn btn-primary btn-sm" style="margin-left:auto">
        <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Buku
    </a>
</div>

<!-- Table -->
<div class="card" style="overflow:hidden">
    <div style="overflow-x:auto">
        <table id="books-table">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Buku</th>
                    <th>Penulis</th>
                    <th>ISBN</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody id="books-tbody">
                @foreach([
                    ['Metodologi Penelitian Kualitatif', 'Dr. Ahmad Fauzan', '978-602-1492-01', 'Pendidikan', 'Terbit', 2026],
                    ['Hukum Perdata Indonesia Modern', 'Prof. Siti Rahayu', '978-602-1492-02', 'Hukum', 'Terbit', 2026],
                    ['Ekonomi Islam Kontemporer', 'Dr. Ridwan Hasan', '978-602-1492-03', 'Ekonomi', 'Review', 2026],
                    ['Teknologi Informasi & Komunikasi', 'Ir. Budi Santoso', '978-602-1492-04', 'Teknologi', 'Terbit', 2025],
                    ['Psikologi Pendidikan Anak', 'Dr. Maya Lestari', '978-602-1492-05', 'Psikologi', 'Draft', 2025],
                    ['Manajemen Sumber Daya Manusia', 'Dr. Hendra Wijaya', '978-602-1492-06', 'Manajemen', 'Terbit', 2025],
                    ['Fikih Kontemporer', 'Ustadz Yusuf Mansur', '978-602-1492-07', 'Agama', 'Terbit', 2024],
                ] as $i => $b)
                <tr data-judul="{{ strtolower($b[0]) }}" data-penulis="{{ strtolower($b[1]) }}" data-isbn="{{ strtolower($b[2]) }}" data-kategori="{{ strtolower($b[3]) }}">
                    <td style="color:#94a3b8;font-size:12px;font-weight:700">{{ $i+1 }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="width:36px;height:48px;border-radius:6px;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:14px;flex-shrink:0;box-shadow:0 2px 6px rgba(5,150,105,0.15)">
                                {{ strtoupper(substr($b[0], 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:700;color:#1e293b;line-height:1.3">{{ $b[0] }}</div>
                                <div style="font-size:11px;color:#94a3b8;margin-top:2px">Tahun Terbit: {{ $b[5] }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-weight:600;color:#334155">{{ $b[1] }}</td>
                    <td style="font-family:monospace;font-size:12px;color:#64748b">{{ $b[2] }}</td>
                    <td>
                        <span class="badge badge-slate">{{ $b[3] }}</span>
                    </td>
                    <td>
                        @if($b[4] === 'Terbit')
                            <span class="badge badge-green">● Terbit</span>
                        @elseif($b[4] === 'Review')
                            <span class="badge badge-amber">● Review</span>
                        @else
                            <span class="badge badge-slate">● Draft</span>
                        @endif
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;justify-content:flex-end;gap:6px">
                            <button class="btn btn-outline btn-sm" onclick="alert('Buku ini siap diedit!')">Edit</button>
                            <button class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fca5a5" onclick="confirm('Apakah Anda yakin ingin menghapus buku ini?')">Hapus</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between">
        <span style="font-size:12px;color:#94a3b8">Menampilkan <strong style="color:#1e293b" id="visible-count">7</strong> dari 248 buku</span>
        <div style="display:flex;align-items:center;gap:6px">
            <button class="btn btn-outline btn-sm" style="padding:4px 10px">←</button>
            <button class="btn btn-primary btn-sm" style="padding:4px 10px">1</button>
            <button class="btn btn-outline btn-sm" style="padding:4px 10px">2</button>
            <button class="btn btn-outline btn-sm" style="padding:4px 10px">→</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function filterBooks() {
    const q = document.getElementById('search-books').value.toLowerCase();
    const kat = document.getElementById('filter-kategori').value.toLowerCase();
    let count = 0;
    
    document.querySelectorAll('#books-tbody tr').forEach(tr => {
        const matchQ = !q || tr.dataset.judul.includes(q) || tr.dataset.penulis.includes(q) || tr.dataset.isbn.includes(q);
        const matchK = !kat || tr.dataset.kategori === kat;
        const show = matchQ && matchK;
        tr.style.display = show ? '' : 'none';
        if(show) count++;
    });
    
    document.getElementById('visible-count').textContent = count;
}
</script>
@endpush
@endsection
