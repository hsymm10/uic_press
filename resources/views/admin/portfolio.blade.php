@extends('admin.layout')

@section('title', 'Portofolio Cover')
@section('page-title', 'Portofolio Cover')
@section('page-desc', 'Kelola buku-buku berprestasi dan cover pilihan untuk ditampilkan di galeri utama')

@section('content')
<div class="card" style="padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:between">
    <div style="font-size:13px;color:#64748b">Menampilkan 4 Buku Unggulan</div>
    <button class="btn btn-primary btn-sm" style="margin-left:auto">
        <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Cover Portofolio
    </button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px">
    @foreach([
        ['Metodologi Penelitian Kualitatif', 'Dr. Ahmad Fauzan', 'Pendidikan', '2026', 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&q=80&w=400'],
        ['Hukum Perdata Indonesia Modern', 'Prof. Siti Rahayu', 'Hukum', '2026', 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&q=80&w=400'],
        ['Ekonomi Islam Kontemporer', 'Dr. Ridwan Hasan', 'Ekonomi', '2026', 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&q=80&w=400'],
        ['Teknologi Informasi & Komunikasi', 'Ir. Budi Santoso', 'Teknologi', '2025', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80&w=400'],
    ] as $pt)
    <div class="card card-hover" style="overflow:hidden;display:flex;flex-direction:column">
        <div style="height:200px;overflow:hidden;background:#cbd5e1;position:relative">
            <img src="{{ $pt[4] }}" alt="{{ $pt[0] }}" style="width:100%;height:100%;object-fit:cover">
            <span class="badge badge-green" style="position:absolute;top:12px;left:12px;box-shadow:0 2px 8px rgba(0,0,0,0.15)">{{ $pt[2] }}</span>
        </div>
        <div style="padding:16px;flex:1;display:flex;flex-direction:column">
            <div style="font-weight:700;font-size:14px;color:#0f172a;line-height:1.3;margin-bottom:4px">{{ $pt[0] }}</div>
            <div style="font-size:12px;color:#64748b;margin-bottom:12px">{{ $pt[1] }} · {{ $pt[3] }}</div>
            <div style="display:flex;gap:8px;margin-top:auto">
                <button class="btn btn-outline btn-sm" style="flex:1">Ganti Cover</button>
                <button class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fca5a5;flex:1">Hapus</button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
