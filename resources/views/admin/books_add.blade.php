@extends('admin.layout')

@section('title', 'Tambah Buku Baru')
@section('page-title', 'Tambah Buku Baru')
@section('page-desc', 'Terbitkan buku baru ke katalog perpustakaan digital UIC Press')

@section('content')
@php $baseUrl = str_replace('/index.php', '', url('/')); @endphp

<div class="card" style="padding:28px;max-width:800px;margin:0 auto">
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px">
        <a href="{{ $baseUrl }}/index.php/admin/buku" class="btn btn-outline btn-sm" style="padding:6px 10px;display:inline-flex;align-items:center">
            <iconify-icon icon="fluent:arrow-left-16-regular" style="font-size:16px"></iconify-icon>
        </a>
        <span style="font-weight:700;color:#64748b">Kembali ke Katalog</span>
    </div>

    <form style="display:flex;flex-direction:column;gap:20px" onsubmit="event.preventDefault(); alert('Buku baru berhasil disimpan ke katalog!'); window.location.href='{{ $baseUrl }}/index.php/admin/buku';">
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
            <!-- Left inputs -->
            <div style="display:flex;flex-direction:column;gap:16px">
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Judul Naskah / Buku</label>
                    <input type="text" class="input" placeholder="Masukkan judul lengkap buku..." required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Penulis</label>
                        <select class="input" required>
                            <option value="">Pilih Penulis...</option>
                            <option value="1">Dr. Budi Pratama</option>
                            <option value="2">Prof. Sari Dewi</option>
                            <option value="3">Ahmad Yani, M.T.</option>
                            <option value="4">Dr. Ahmad Fauzan</option>
                            <option value="5">Prof. Siti Rahayu</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Kategori</label>
                        <select class="input" required>
                            <option value="">Pilih Kategori...</option>
                            <option value="Pendidikan">Pendidikan</option>
                            <option value="Hukum">Hukum</option>
                            <option value="Ekonomi">Ekonomi</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Psikologi">Psikologi</option>
                            <option value="Agama">Agama</option>
                        </select>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">ISBN</label>
                        <input type="text" class="input" placeholder="Contoh: 978-602-xxx-xx" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Tahun Terbit</label>
                        <input type="number" class="input" value="{{ date('Y') }}" required>
                    </div>
                </div>

                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Sinopsis / Deskripsi Buku</label>
                    <textarea class="input" style="height:100px;resize:none" placeholder="Tulis sinopsis ringkas buku di sini..."></textarea>
                </div>
            </div>

            <!-- Right Cover Upload -->
            <div>
                <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px">Cover Buku</label>
                <div style="border:2px dashed #cbd5e1;border-radius:12px;height:240px;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px;cursor:pointer;background:#f8fafc" onclick="alert('Pilih gambar cover dari lokal komputer')">
                    <iconify-icon icon="fluent:image-add-24-regular" style="font-size:40px;color:#94a3b8;margin-bottom:12px"></iconify-icon>
                    <span style="font-size:12px;font-weight:700;color:#64748b;text-align:center">Upload Gambar Cover</span>
                    <span style="font-size:10px;color:#94a3b8;margin-top:4px;text-align:center">Rasio 3:4 disarankan (JPG, PNG)</span>
                </div>

                <div style="margin-top:20px">
                    <label style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:8px">Status Publikasi</label>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;cursor:pointer">
                            <input type="radio" name="status" value="Terbit" checked style="accent-color:#059669">
                            <span>🟢 Terbit (Publik)</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;cursor:pointer">
                            <input type="radio" name="status" value="Review" style="accent-color:#059669">
                            <span>🟡 Sedang Review</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;cursor:pointer">
                            <input type="radio" name="status" value="Draft" style="accent-color:#059669">
                            <span>⚪ Simpan sebagai Draft</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:16px;border-top:1px solid #f1f5f9;padding-top:20px">
            <a href="{{ $baseUrl }}/index.php/admin/buku" class="btn btn-outline" style="font-size:13px">Batal</a>
            <button type="submit" class="btn btn-primary" style="font-size:13px">Simpan Buku</button>
        </div>
    </form>
</div>
@endsection
