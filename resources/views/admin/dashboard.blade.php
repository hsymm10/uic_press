@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-desc', 'Ringkasan aktivitas dan statistik UIC Press secara real-time')

@php
    $baseUrl = str_replace('/index.php', '', url('/'));
    $path = storage_path('app/orders.json');
    $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
    $totalOrders = count($orders);
    $lunasOrders = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'LUNAS'));
    $pendingOrders = $totalOrders - $lunasOrders;

    $totalSales = 0;
    foreach($orders as $o){
        $n = preg_replace('/[^0-9]/', '', $o['total'] ?? '0');
        $totalSales += (int)$n;
    }

    $recentOrders = array_slice($orders, 0, 5);
@endphp

@section('content')

<!-- Stats Grid -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-bottom:28px">
    <div class="stat-card green card-hover" style="display:flex;align-items:center;justify-content:between">
        <div>
            <div style="font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Pendapatan</div>
            <div style="font-size:24px;font-weight:900;color:#064e3b;line-height:1.2">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            <div style="font-size:11px;color:#059669;margin-top:6px;font-weight:600">Dari simulasi pembayaran</div>
        </div>
        <div style="margin-left:auto;width:48px;height:48px;border-radius:12px;background:rgba(52,211,153,0.2);display:flex;align-items:center;justify-content:center;color:#059669">
            <svg style="width:24px;height:24px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M3 12a9 9 0 1118 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="stat-card blue card-hover" style="display:flex;align-items:center;justify-content:between">
        <div>
            <div style="font-size:11px;font-weight:700;color:#1d4ed8;text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Total Pesanan</div>
            <div style="font-size:24px;font-weight:900;color:#1e3a8a;line-height:1.2">{{ $totalOrders }}</div>
            <div style="font-size:11px;color:#2563eb;margin-top:6px;font-weight:600">Pesanan buku masuk</div>
        </div>
        <div style="margin-left:auto;width:48px;height:48px;border-radius:12px;background:rgba(59,130,246,0.2);display:flex;align-items:center;justify-content:center;color:#2563eb">
            <svg style="width:24px;height:24px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </div>
    </div>

    <div class="stat-card amber card-hover" style="display:flex;align-items:center;justify-content:between">
        <div>
            <div style="font-size:11px;font-weight:700;color:#b45309;text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Pesanan Lunas</div>
            <div style="font-size:24px;font-weight:900;color:#78350f;line-height:1.2">{{ $lunasOrders }}</div>
            <div style="font-size:11px;color:#d97706;margin-top:6px;font-weight:600">Sukses terbayar</div>
        </div>
        <div style="margin-left:auto;width:48px;height:48px;border-radius:12px;background:rgba(245,158,11,0.2);display:flex;align-items:center;justify-content:center;color:#d97706">
            <svg style="width:24px;height:24px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="stat-card purple card-hover" style="display:flex;align-items:center;justify-content:between">
        <div>
            <div style="font-size:11px;font-weight:700;color:#6d28d9;text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Pesanan Pending</div>
            <div style="font-size:24px;font-weight:900;color:#4c1d95;line-height:1.2">{{ $pendingOrders }}</div>
            <div style="font-size:11px;color:#7c3aed;margin-top:6px;font-weight:600">Menunggu pembayaran</div>
        </div>
        <div style="margin-left:auto;width:48px;height:48px;border-radius:12px;background:rgba(139,92,246,0.2);display:flex;align-items:center;justify-content:center;color:#7c3aed">
            <svg style="width:24px;height:24px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>
</div>

<!-- Main Grid -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start">

    <!-- Recent Orders -->
    <div class="card" style="overflow:hidden">
        <div style="padding:16px 20px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:between">
            <h3 style="font-size:14px;font-weight:800;color:#0f172a;margin:0">Pesanan Masuk Terbaru</h3>
            <a href="{{ $baseUrl }}/index.php/admin/pesanan" style="font-size:12px;font-weight:700;color:#059669;text-decoration:none">Lihat Semua →</a>
        </div>
        
        @if(count($recentOrders) === 0)
            <div style="padding:48px 20px;text-align:center">
                <p style="color:#94a3b8;font-size:13px">Belum ada pesanan terbaru masuk.</p>
            </div>
        @else
            <div style="overflow-x:auto">
                <table style="width:100%">
                    <thead>
                        <tr>
                            <th>No Invoice</th>
                            <th>Penulis</th>
                            <th>Judul Buku</th>
                            <th>Paket</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $ro)
                        <tr>
                            <td>
                                <span style="font-family:monospace;font-size:11px;font-weight:700;color:#059669;background:#f0fdf4;padding:2px 6px;border-radius:4px">
                                    {{ $ro['invoice_no'] ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight:600;color:#1e293b;font-size:13px">{{ $ro['nama'] ?? '-' }}</div>
                                <div style="font-size:10px;color:#94a3b8">{{ $ro['email'] ?? '-' }}</div>
                            </td>
                            <td>
                                <div style="font-weight:600;color:#334155;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $ro['judul'] ?? '' }}">
                                    {{ $ro['judul'] ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-slate" style="font-size:10px">{{ $ro['paket'] ?? '-' }}</span>
                            </td>
                            <td style="font-weight:700;color:#1e293b">{{ $ro['total'] ?? '-' }}</td>
                            <td>
                                @if(($ro['status'] ?? '') === 'LUNAS')
                                    <span class="badge badge-green" style="padding:2px 8px;font-size:10px">LUNAS</span>
                                @else
                                    <span class="badge badge-amber" style="padding:2px 8px;font-size:10px">PENDING</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Quick Tools & Statistics -->
    <div style="display:flex;flex-direction:column;gap:24px">
        <!-- Quick Actions -->
        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 16px">Aksi Cepat</h3>
            <div style="display:flex;flex-direction:column;gap:10px">
                <a href="{{ $baseUrl }}/index.php/admin/orders/export" class="btn btn-primary" style="justify-content:center;font-size:13px">
                    <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Export Semua Pesanan (CSV)
                </a>
                <a href="{{ $baseUrl }}" target="_blank" class="btn btn-outline" style="justify-content:center;font-size:13px">
                    <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka Wizard Pendaftaran
                </a>
            </div>
        </div>

        <!-- Distribution chart (Custom CSS Chart) -->
        <div class="card" style="padding:20px">
            <h3 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 16px">Distribusi Paket Pilihan</h3>
            @php
                $indieCount = 0;
                $standardCount = 0;
                $premiumCount = 0;
                foreach($orders as $o){
                    $pkt = strtolower($o['paket'] ?? '');
                    if(str_contains($pkt, 'indie')) $indieCount++;
                    elseif(str_contains($pkt, 'standard')) $standardCount++;
                    elseif(str_contains($pkt, 'premium')) $premiumCount++;
                }
                $maxVal = max($indieCount, $standardCount, $premiumCount, 1);
                $indiePercent = round(($indieCount / $maxVal) * 100);
                $stdPercent = round(($standardCount / $maxVal) * 100);
                $premPercent = round(($premiumCount / $maxVal) * 100);
            @endphp
            <div style="display:flex;flex-direction:column;gap:14px">
                <div>
                    <div style="display:flex;justify-content:between;font-size:12px;margin-bottom:4px">
                        <span style="font-weight:700;color:#475569">Indie Package</span>
                        <span style="margin-left:auto;font-weight:700;color:#0f172a">{{ $indieCount }}</span>
                    </div>
                    <div style="height:8px;background:#f1f5f9;border-radius:999px;overflow:hidden">
                        <div style="width:{{ $indiePercent }}%;height:100%;background:#10b981;border-radius:999px"></div>
                    </div>
                </div>

                <div>
                    <div style="display:flex;justify-content:between;font-size:12px;margin-bottom:4px">
                        <span style="font-weight:700;color:#475569">Standard Package</span>
                        <span style="margin-left:auto;font-weight:700;color:#0f172a">{{ $standardCount }}</span>
                    </div>
                    <div style="height:8px;background:#f1f5f9;border-radius:999px;overflow:hidden">
                        <div style="width:{{ $stdPercent }}%;height:100%;background:#3b82f6;border-radius:999px"></div>
                    </div>
                </div>

                <div>
                    <div style="display:flex;justify-content:between;font-size:12px;margin-bottom:4px">
                        <span style="font-weight:700;color:#475569">Premium Package</span>
                        <span style="margin-left:auto;font-weight:700;color:#0f172a">{{ $premiumCount }}</span>
                    </div>
                    <div style="height:8px;background:#f1f5f9;border-radius:999px;overflow:hidden">
                        <div style="width:{{ $premPercent }}%;height:100%;background:#8b5cf6;border-radius:999px"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
