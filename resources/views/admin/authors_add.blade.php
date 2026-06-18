@extends('admin.layout')

@section('title', 'Tambah Penulis Baru')
@section('page-title', 'Tambah Penulis Baru')
@section('page-desc', 'Daftarkan kontributor naskah dan dosen baru ke sistem UIC Press')

@section('content')
@php $baseUrl = str_replace('/index.php', '', url('/')); @endphp

<div class="card" style="padding:28px;max-width:600px;margin:0 auto">
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px">
        <a href="{{ $baseUrl }}/index.php/admin/penulis" class="btn btn-outline btn-sm" style="padding:6px 10px;display:inline-flex;align-items:center">
            <iconify-icon icon="fluent:arrow-left-16-regular" style="font-size:16px"></iconify-icon>
        </a>
        <span style="font-weight:700;color:#64748b">Kembali ke Daftar Penulis</span>
    </div>

    <form style="display:flex;flex-direction:column;gap:20px" onsubmit="event.preventDefault(); alert('Penulis baru berhasil didaftarkan!'); window.location.href='{{ $baseUrl }}/index.php/admin/penulis';">
        <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Nama Lengkap & Gelar</label>
            <input type="text" class="input" placeholder="Contoh: Dr. Budi Pratama, M.E." required>
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Afiliasi / Fakultas / Instansi</label>
            <input type="text" class="input" placeholder="Contoh: Fakultas Ekonomi UIC" required>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div>
                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Alamat Email</label>
                <input type="email" class="input" placeholder="nama@email.com" required>
            </div>
            <div>
                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">No. Whatsapp / Kontak</label>
                <input type="text" class="input" placeholder="08xxxxxxxxxx" required>
            </div>
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:8px">Status Akun</label>
            <div style="display:flex;gap:16px">
                <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#334155;cursor:pointer">
                    <input type="radio" name="status" value="Aktif" checked style="accent-color:#059669">
                    <span>🟢 Aktif (Bisa Mengajukan Naskah)</span>
                </label>
                <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#334155;cursor:pointer">
                    <input type="radio" name="status" value="Nonaktif" style="accent-color:#059669">
                    <span>🔴 Nonaktifkan</span>
                </label>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:16px;border-top:1px solid #f1f5f9;padding-top:20px">
            <a href="{{ $baseUrl }}/index.php/admin/penulis" class="btn btn-outline" style="font-size:13px">Batal</a>
            <button type="submit" class="btn btn-primary" style="font-size:13px">Daftarkan Penulis</button>
        </div>
    </form>
</div>
@endsection
