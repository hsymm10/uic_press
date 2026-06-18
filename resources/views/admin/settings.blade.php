@extends('admin.layout')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-desc', 'Ubah data instansi, konfigurasi kontak, dan akun administrator')

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start">
    <div class="card" style="padding:24px">
        <h3 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 20px">Pengaturan Instansi & Kontak</h3>
        <form style="display:flex;flex-direction:column;gap:16px">
            <div>
                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Nama Instansi</label>
                <input type="text" class="input" value="UIC Press (Universitas Ibnu Chaldun Jakarta)">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">No. Whatsapp Kontak</label>
                    <input type="text" class="input" value="08123456789">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Email Resmi Penerbitan</label>
                    <input type="email" class="input" value="uicpress@uic.ac.id">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Alamat Kantor</label>
                <textarea class="input" style="height:80px;resize:none">Jalan Pemuda I No. 97, Rawamangun, Pulo Gadung, Jakarta Timur, DKI Jakarta 13220</textarea>
            </div>
            <div style="display:flex;justify-content:flex-end">
                <button type="button" class="btn btn-primary" onclick="alert('Pengaturan kontak berhasil disimpan!')">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 16px">Akun Super Admin</h3>
            <div style="display:flex;flex-direction:column;gap:12px">
                <div>
                    <div style="font-size:11px;color:#94a3b8;margin-bottom:2px">Email Akun</div>
                    <div style="font-size:13.5px;font-weight:700;color:#1e293b">admin@uicpress.ac.id</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#94a3b8;margin-bottom:2px">Terakhir Login</div>
                    <div style="font-size:13.5px;font-weight:700;color:#1e293b">Hari ini, {{ now()->format('H:i') }} WIB</div>
                </div>
                <button class="btn btn-outline btn-sm" style="margin-top:8px">Ganti Password</button>
            </div>
        </div>
    </div>
</div>
@endsection
