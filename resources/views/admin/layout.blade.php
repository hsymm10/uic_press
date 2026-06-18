<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Dashboard') | UIC Press Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        *{box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;margin:0}

        /* ── Sidebar ── */
        .sidebar{
            width:260px;min-height:100vh;flex-shrink:0;
            background:linear-gradient(180deg,#0f172a 0%,#0d1f17 100%);
            border-right:1px solid rgba(52,211,153,.1);
            display:flex;flex-direction:column;
            position:sticky;top:0;height:100vh;overflow-y:auto;
        }
        .sidebar-logo{
            padding:22px 20px;
            border-bottom:1px solid rgba(52,211,153,.1);
            background:linear-gradient(135deg,rgba(5,150,105,.15),transparent);
        }
        .logo-mark{
            width:40px;height:40px;border-radius:12px;
            background:linear-gradient(135deg,#059669,#34d399);
            display:flex;align-items:center;justify-content:center;
            color:#fff;font-weight:900;font-size:20px;
            box-shadow:0 4px 14px rgba(5,150,105,.4);
            flex-shrink:0;
        }
        .nav-section-title{
            font-size:10px;font-weight:700;text-transform:uppercase;
            letter-spacing:.1em;color:#334155;
            padding:16px 20px 6px;
        }
        .nav-link{
            display:flex;align-items:center;gap:11px;
            padding:10px 16px;margin:2px 10px;border-radius:10px;
            font-size:13.5px;font-weight:500;color:#64748b;
            transition:all .18s;cursor:pointer;text-decoration:none;
            position:relative;
        }
        .nav-link svg{width:17px;height:17px;flex-shrink:0;transition:all .18s}
        .nav-link:hover{background:rgba(52,211,153,.1);color:#34d399}
        .nav-link.active{
            background:linear-gradient(90deg,rgba(52,211,153,.18),rgba(52,211,153,.06));
            color:#34d399;font-weight:600;
        }
        .nav-link.active::before{
            content:'';position:absolute;left:-10px;top:50%;transform:translateY(-50%);
            width:3px;height:20px;border-radius:0 3px 3px 0;
            background:linear-gradient(180deg,#34d399,#059669);
        }
        .nav-badge{
            margin-left:auto;background:rgba(52,211,153,.2);color:#34d399;
            font-size:10px;font-weight:700;padding:1px 8px;border-radius:999px;
        }
        .nav-badge.red{background:rgba(239,68,68,.2);color:#f87171}

        /* ── Main area ── */
        .main-content{flex:1;min-height:100vh;background:#f1f5f9}

        /* ── Top bar ── */
        .topbar{
            background:#fff;border-bottom:1px solid #e2e8f0;
            padding:14px 32px;display:flex;align-items:center;
            justify-content:space-between;position:sticky;top:0;z-index:50;
        }
        .topbar-breadcrumb{display:flex;flex-direction:column;gap:2px}
        .page-title-text{font-size:18px;font-weight:800;color:#0f172a;line-height:1.2}
        .page-desc-text{font-size:12px;color:#94a3b8}

        /* ── Cards ── */
        .card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.04)}
        .card-hover{transition:all .2s}
        .card-hover:hover{box-shadow:0 8px 25px rgba(0,0,0,.08);transform:translateY(-2px)}

        /* ── Stat cards ── */
        .stat-card{padding:22px;border-radius:16px;border:1px solid transparent}
        .stat-card.green{background:linear-gradient(135deg,#ecfdf5,#d1fae5);border-color:#a7f3d0}
        .stat-card.blue{background:linear-gradient(135deg,#eff6ff,#dbeafe);border-color:#bfdbfe}
        .stat-card.amber{background:linear-gradient(135deg,#fffbeb,#fef3c7);border-color:#fde68a}
        .stat-card.purple{background:linear-gradient(135deg,#faf5ff,#ede9fe);border-color:#ddd6fe}
        .stat-card.red{background:linear-gradient(135deg,#fff1f2,#ffe4e6);border-color:#fecdd3}

        /* ── Badges ── */
        .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700}
        .badge-green{background:#dcfce7;color:#15803d}
        .badge-amber{background:#fef3c7;color:#b45309}
        .badge-red{background:#fee2e2;color:#dc2626}
        .badge-slate{background:#f1f5f9;color:#475569}
        .badge-blue{background:#dbeafe;color:#1d4ed8}

        /* ── Table ── */
        table{width:100%;border-collapse:collapse}
        th{text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;padding:12px 16px;background:#f8fafc;border-bottom:1px solid #e2e8f0}
        td{padding:14px 16px;border-bottom:1px solid #f1f5f9;font-size:13.5px;color:#334155;vertical-align:middle}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f8fafc}

        /* ── Buttons ── */
        .btn{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;transition:all .18s;border:none;text-decoration:none}
        .btn-primary{background:linear-gradient(135deg,#059669,#34d399);color:#fff;box-shadow:0 4px 12px rgba(5,150,105,.25)}
        .btn-primary:hover{box-shadow:0 6px 18px rgba(5,150,105,.35);transform:translateY(-1px)}
        .btn-outline{background:#fff;color:#475569;border:1.5px solid #e2e8f0}
        .btn-outline:hover{border-color:#94a3b8;color:#1e293b}
        .btn-danger{background:#fee2e2;color:#dc2626}
        .btn-danger:hover{background:#fecaca}
        .btn-sm{padding:6px 12px;font-size:12px;border-radius:8px}

        /* ── Form inputs ── */
        .input{width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:13.5px;font-family:inherit;outline:none;transition:all .18s;background:#fff}
        .input:focus{border-color:#34d399;box-shadow:0 0 0 3px rgba(52,211,153,.12)}
        select.input{cursor:pointer}

        /* ── Scrollbar ── */
        ::-webkit-scrollbar{width:6px;height:6px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:3px}
        ::-webkit-scrollbar-thumb:hover{background:#94a3b8}
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100">
    <div style="display:flex">
        <!-- ═══ SIDEBAR ═══ -->
        <aside class="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <div style="display:flex;align-items:center;gap:12px">
                    <div class="logo-mark">U</div>
                    <div>
                        <div style="color:#fff;font-weight:800;font-size:15px;line-height:1.2">UIC Press</div>
                        <div style="color:#34d399;font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase">Super Admin</div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav style="flex:1;padding:8px 0">
                @php $baseUrl = str_replace('/index.php','',url('/')); @endphp

                <div class="nav-section-title">Utama</div>
                <a href="{{ $baseUrl }}/index.php/admin" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    Dashboard
                </a>

                <div class="nav-section-title">Manajemen</div>
                <a href="{{ $baseUrl }}/index.php/admin/pesanan" class="nav-link {{ request()->is('admin/pesanan') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    Pesanan Masuk
                    <span class="nav-badge" id="sidebar-order-count">0</span>
                </a>
                <a href="{{ $baseUrl }}/index.php/admin/buku" class="nav-link {{ request()->is('admin/buku') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Katalog Buku
                </a>
                <a href="{{ $baseUrl }}/index.php/admin/penulis" class="nav-link {{ request()->is('admin/penulis') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Data Penulis
                </a>
                <a href="{{ $baseUrl }}/index.php/admin/pesan" class="nav-link {{ request()->is('admin/pesan') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Pesan Kontak
                    <span class="nav-badge red">3</span>
                </a>

                <div class="nav-section-title">Konten</div>
                <a href="{{ $baseUrl }}/index.php/admin/layanan" class="nav-link {{ request()->is('admin/layanan') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Paket Layanan
                </a>
                <a href="{{ $baseUrl }}/index.php/admin/portofolio" class="nav-link {{ request()->is('admin/portofolio') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Portofolio
                </a>

                <div class="nav-section-title">Sistem</div>
                <a href="{{ $baseUrl }}/index.php/admin/pengaturan" class="nav-link {{ request()->is('admin/pengaturan') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan
                </a>
                <a href="{{ $baseUrl }}" target="_blank" class="nav-link">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Website
                </a>
            </nav>

            <!-- User card -->
            <div style="padding:14px;border-top:1px solid rgba(52,211,153,.1)">
                <div style="display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.04);border:1px solid rgba(52,211,153,.1);border-radius:12px;padding:12px">
                    <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:14px;flex-shrink:0">A</div>
                    <div style="flex:1;min-width:0">
                        <div style="color:#f1f5f9;font-size:13px;font-weight:700">Super Admin</div>
                        <div style="color:#475569;font-size:11px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">admin@uicpress.ac.id</div>
                    </div>
                    <svg style="width:15px;height:15px;color:#475569;flex-shrink:0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </div>
            </div>
        </aside>

        <!-- ═══ MAIN ═══ -->
        <div class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="topbar-breadcrumb">
                    <div class="page-title-text">@yield('page-title','Dashboard')</div>
                    <div class="page-desc-text">@yield('page-desc','Panel kontrol UIC Press')</div>
                </div>
                <div style="display:flex;align-items:center;gap:12px">
                    <!-- Notification Bell -->
                    <button style="position:relative;width:38px;height:38px;border-radius:10px;background:#f8fafc;border:1.5px solid #e2e8f0;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .18s" onmouseenter="this.style.borderColor='#34d399'" onmouseleave="this.style.borderColor='#e2e8f0'">
                        <svg style="width:17px;height:17px;color:#64748b" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span id="notif-badge" style="position:absolute;top:6px;right:6px;width:8px;height:8px;border-radius:50%;background:#ef4444;border:2px solid #fff;display:none"></span>
                    </button>
                    <div style="width:1px;height:28px;background:#e2e8f0"></div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="text-align:right">
                            <div style="font-size:13px;font-weight:700;color:#0f172a">Super Admin</div>
                            <div style="font-size:11px;color:#94a3b8">{{ now()->locale('id')->isoFormat('D MMM Y') }}</div>
                        </div>
                        <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#059669,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:15px">A</div>
                    </div>
                </div>
            </header>

            <!-- Content area -->
            <div style="padding:28px 32px">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        // Load order count for sidebar badge
        fetch('{{ $baseUrl }}/index.php/admin/orders/export', {method:'HEAD'})
            .catch(()=>{});
        // Fetch count via API
        (async () => {
            try {
                const r = await fetch('{{ $baseUrl }}/index.php/admin/pesanan?json=1');
                if(r.ok){ const d = await r.json(); if(d.count){ document.getElementById('sidebar-order-count').textContent = d.count; } }
            } catch(e){}
        })();
    </script>
    @stack('scripts')
</body>
</html>
