@extends('admin.layout')

@section('title', 'Data Penulis')
@section('page-title', 'Data Penulis')
@section('page-desc', 'Daftar penulis terdaftar dan kontributor naskah di UIC Press')

@section('content')
<div class="card" style="padding:16px 20px;margin-bottom:16px;display:flex;flex-wrap:wrap;align-items:center;gap:12px">
    <div class="input" style="display:flex;align-items:center;flex:1;min-width:220px;max-width:360px;padding:0 12px">
        <iconify-icon icon="fluent:search-16-regular" style="color:#94a3b8;margin-right:8px"></iconify-icon>
        <input type="text" id="search-authors" placeholder="Cari nama penulis, instansi, email..." style="border:none;outline:none;background:transparent;width:100%">
    </div>
    <button class="btn btn-primary btn-sm" style="margin-left:auto">
        <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Penulis
    </button>
</div>

<div class="card" style="overflow:hidden">
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Penulis</th>
                    <th>Instansi/Fakultas</th>
                    <th>Kontak</th>
                    <th>Jumlah Buku</th>
                    <th>Status Akun</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['Dr. Budi Pratama', 'Fakultas Ekonomi UIC', 'budi.pratama@email.com', '4 Buku', 'Aktif'],
                    ['Prof. Sari Dewi', 'Fakultas Ilmu Sosial UIC', 'sari.dewi@email.com', '7 Buku', 'Aktif'],
                    ['Ahmad Yani, M.T.', 'Fakultas Teknik Informatika UIC', 'ahmad.yani@email.com', '2 Buku', 'Aktif'],
                    ['Dr. Ahmad Fauzan', 'Fakultas Agama Islam UIC', 'ahmad.fauzan@email.com', '12 Buku', 'Aktif'],
                    ['Prof. Siti Rahayu', 'Fakultas Hukum UIC', 'siti.rahayu@email.com', '9 Buku', 'Aktif'],
                ] as $p)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;flex-shrink:0">
                                {{ strtoupper(substr($p[0], 0, 1)) }}
                            </div>
                            <div style="font-weight:600;color:#1e293b">{{ $p[0] }}</div>
                        </div>
                    </td>
                    <td>{{ $p[1] }}</td>
                    <td style="color:#64748b">{{ $p[2] }}</td>
                    <td style="font-weight:700;color:#0f172a">{{ $p[3] }}</td>
                    <td>
                        <span class="badge badge-green">● {{ $p[4] }}</span>
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;justify-content:flex-end;gap:6px">
                            <button class="btn btn-outline btn-sm">Edit</button>
                            <button class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fca5a5">Hapus</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
