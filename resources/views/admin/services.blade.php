@extends('admin.layout')

@section('title', 'Paket Layanan')
@section('page-title', 'Paket Layanan')
@section('page-desc', 'Kelola paket dan penawaran penerbitan buku UIC Press')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px">
    @foreach([
        ['Indie Package', 'Rp 2.999.000', 'Cocok untuk penulis pemula yang ingin menerbitkan karya mandiri dengan anggaran terbatas.', ['Pendaftaran ISBN', 'Cetak 10 Ekspl', 'Editor & Cover Standard', 'Distribusi E-Book'], 'green'],
        ['Standard Package', 'Rp 5.499.000', 'Pilihan terbaik untuk akademisi/dosen yang membutuhkan buku referensi formal.', ['Pendaftaran ISBN & Barcode', 'Cetak 30 Ekspl', 'Editor & Cover Premium', 'Distribusi Toko Buku', 'Promosi Media Sosial'], 'blue'],
        ['Premium Package', 'Rp 8.999.000', 'Layanan terlengkap dengan dukungan penuh editorial, cetak mewah, dan pemasaran skala nasional.', ['ISBN & Sertifikat Perpusnas', 'Cetak 100 Ekspl (Hardcover)', 'Editorial Profesional', 'Distribusi Seluruh Indonesia', 'Launching & Press Release'], 'purple'],
    ] as $s)
    <div class="card card-hover" style="padding:24px;border-top:4px solid {{ $s[4] === 'green' ? '#10b981' : ($s[4] === 'blue' ? '#3b82f6' : '#8b5cf6') }}">
        <div style="font-size:18px;font-weight:800;color:#0f172a">{{ $s[0] }}</div>
        <div style="font-size:24px;font-weight:900;color:{{ $s[4] === 'green' ? '#059669' : ($s[4] === 'blue' ? '#2563eb' : '#7c3aed') }};margin:8px 0">{{ $s[1] }}</div>
        <p style="font-size:13px;color:#64748b;line-height:1.5;margin-bottom:20px">{{ $s[2] }}</p>
        
        <div style="font-size:11px;font-weight:700;color:#334155;text-transform:uppercase;margin-bottom:10px">Fitur Paket:</div>
        <ul style="padding-left:16px;margin:0 0 24px;font-size:12.5px;color:#475569;line-height:1.8">
            @foreach($s[3] as $feat)
            <li>{{ $feat }}</li>
            @endforeach
        </ul>
        
        <div style="display:flex;gap:10px">
            <button class="btn btn-outline btn-sm" style="flex:1">Edit Fitur</button>
            <button class="btn btn-outline btn-sm" style="flex:1">Ubah Harga</button>
        </div>
    </div>
    @endforeach
</div>
@endsection
