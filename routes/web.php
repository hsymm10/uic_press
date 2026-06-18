<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
Route::get('/tentang-kami', fn() => view('about'));
Route::get('/layanan', fn() => view('services'));
Route::get('/cari-buku', fn() => view('search'));
Route::get('/kontak', fn() => view('contact'));

Route::get('/pantau-progres', fn() => view('tracking'));
Route::get('/panduan', fn() => view('panduan'));
Route::get('/konfirmasi', fn() => view('konfirmasi'));

// =============================================
// ADMIN PANEL ROUTES
// =============================================
Route::prefix('admin')->group(function () {
    Route::get('/',          fn() => view('admin.dashboard'));
    Route::get('/buku',      fn() => view('admin.books'));
    Route::get('/buku/tambah', fn() => view('admin.books_add'));
    Route::get('/penulis',   fn() => view('admin.authors'));
    Route::get('/penulis/tambah', fn() => view('admin.authors_add'));
    Route::get('/layanan',   fn() => view('admin.services'));
    Route::get('/pesanan', function () {
        if (request()->has('json')) {
            $path = storage_path('app/orders.json');
            $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
            return response()->json(['count' => count($orders)]);
        }
        return view('admin.orders');
    });
    Route::get('/pesan',     fn() => view('admin.messages'));
    Route::get('/portofolio',fn() => view('admin.portfolio'));
    Route::get('/pengaturan',fn() => view('admin.settings'));

    // Order management API
    Route::post('/orders/store', function (\Illuminate\Http\Request $req) {
        $path = storage_path('app/orders.json');
        $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
        $order = $req->only([
            'invoice_no','nama','kontak','email','judul','kategori',
            'format','paket','total','metode','tanggal','status',
            'ukuran','kertas','cetak','cover'
        ]);
        $order['created_at'] = now()->toDateTimeString();
        $order['id'] = uniqid('ORD-');
        
        // Initialize progress
        $order['progress_step'] = 1;
        $order['progress_note'] = 'Naskah masuk dalam sistem antrean review administrative.';
        $order['progress_updated_at'] = now()->toDateString();
        
        array_unshift($orders, $order);
        file_put_contents($path, json_encode($orders, JSON_PRETTY_PRINT));
        return response()->json(['success' => true, 'id' => $order['id']]);
    });

    Route::post('/orders/update-progress', function (\Illuminate\Http\Request $req) {
        $path = storage_path('app/orders.json');
        $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
        $inv = $req->input('invoice_no');
        $step = (int)$req->input('progress_step', 1);
        $note = $req->input('progress_note', '');
        
        $updated = false;
        foreach ($orders as &$o) {
            if (($o['invoice_no'] ?? '') === $inv) {
                $o['progress_step'] = $step;
                $o['progress_note'] = $note;
                $o['progress_updated_at'] = now()->toDateString();
                $updated = true;
                break;
            }
        }
        if ($updated) {
            file_put_contents($path, json_encode($orders, JSON_PRETTY_PRINT));
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Invoice tidak ditemukan'], 404);
    });

    Route::get('/orders/export', function () {
        $path = storage_path('app/orders.json');
        $orders = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="pesanan-uicpress-'.date('Y-m-d').'.csv"'];
        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No Invoice','Nama Penulis','Kontak','Email','Judul Buku','Kategori','Format','Paket','Total','Metode Bayar','Tanggal','Status']);
            foreach ($orders as $o) {
                fputcsv($file, [
                    $o['invoice_no'] ?? '-', $o['nama'] ?? '-', $o['kontak'] ?? '-',
                    $o['email'] ?? '-', $o['judul'] ?? '-', $o['kategori'] ?? '-',
                    $o['format'] ?? '-', $o['paket'] ?? '-', $o['total'] ?? '-',
                    $o['metode'] ?? '-', $o['tanggal'] ?? '-', $o['status'] ?? '-',
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    });
});
