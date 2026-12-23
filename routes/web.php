<?php

use App\Http\Controllers\BackOffice\AgendaController;
use App\Http\Controllers\BackOffice\AuthController;
use App\Http\Controllers\BackOffice\DashboardController;
use App\Http\Controllers\BackOffice\KategoriController;
use App\Http\Controllers\BackOffice\PengaturanTokoController;
use App\Http\Controllers\BackOffice\PesananController as PesananBackOffice;
use App\Http\Controllers\BackOffice\PesanEmailController;
use App\Http\Controllers\BackOffice\PesanWhatsappController;
use App\Http\Controllers\BackOffice\ProdukController as ProdukBackOffice;
use App\Http\Controllers\FrontOffice\BahasaController;
use App\Http\Controllers\FrontOffice\CheckoutController;
use App\Http\Controllers\FrontOffice\HalamanController;
use App\Http\Controllers\FrontOffice\KeranjangController;
use App\Http\Controllers\FrontOffice\ProdukController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\MidtransNotifikasiController;
use App\Http\Controllers\OngkirController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::get('/bahasa/{kode}', [BahasaController::class, 'ganti'])->name('bahasa.ganti');

Route::get('/', [HalamanController::class, 'home'])->name('home');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// Dipanggil server Midtrans, bukan browser, sehingga tidak membawa token CSRF.
Route::post('/midtrans/notifikasi', MidtransNotifikasiController::class)
    ->withoutMiddleware([PreventRequestForgery::class])
    ->name('midtrans.notifikasi');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
// {produk:slug} artinya: carikan produk berdasarkan kolom slug
Route::get('/produk/{produk:slug}', [ProdukController::class, 'show'])->name('produk.show');

Route::prefix('back-office')->name('back-office.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('admin')
        ->name('dashboard');

    Route::middleware('admin')->group(function () {
        Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::resource('produk', ProdukBackOffice::class)->except(['show']);

        Route::resource('pesanan', PesananBackOffice::class)->only(['index', 'show']);
        Route::patch('pesanan/{pesanan}/status', [PesananBackOffice::class, 'ubahStatus'])
            ->name('pesanan.status');

        // ---------- WhatsApp (Pertemuan 12) ----------
        Route::get('/whatsapp', [PesanWhatsappController::class, 'index'])->name('whatsapp.index');
        Route::post('/whatsapp/uji', [PesanWhatsappController::class, 'kirimUji'])
            ->middleware('throttle:5,1')
            ->name('whatsapp.uji');
        Route::post('/whatsapp/{pesan}/kirim-ulang', [PesanWhatsappController::class, 'kirimUlang'])
            ->middleware('throttle:10,1')
            ->name('whatsapp.kirim_ulang');

        // ---------- Email (Pertemuan 13) ----------
        Route::get('/email', [PesanEmailController::class, 'index'])->name('email.index');
        Route::post('/email/{email}/kirim-ulang', [PesanEmailController::class, 'kirimUlang'])
            ->middleware('throttle:10,1')
            ->name('email.kirim_ulang');
        // Wajib di dalam middleware('admin'): isinya data pribadi pembeli
        Route::get('/email/pratinjau/{jenis}/{pesanan}', [PesanEmailController::class, 'pratinjau'])
            ->whereIn('jenis', ['diterima', 'lunas', 'dikirim'])
            ->name('email.pratinjau');

        // ---------- Kalender agenda (Pertemuan 14) ----------
        Route::controller(AgendaController::class)->prefix('agenda')->name('agenda.')->group(function () {
            Route::get('/data', 'data')->name('data');
            Route::post('/', 'store')->name('store');
            Route::put('/{agenda}', 'update')->name('update');
            Route::patch('/{agenda}/geser', 'geser')->name('geser');
            Route::delete('/{agenda}', 'destroy')->name('destroy');
        });

        // ---------- Pengaturan toko & peta (Pertemuan 15) ----------
        Route::get('/pengaturan-toko', [PengaturanTokoController::class, 'edit'])->name('pengaturan_toko.edit');
        Route::put('/pengaturan-toko', [PengaturanTokoController::class, 'update'])->name('pengaturan_toko.update');
    });
});

Route::controller(KeranjangController::class)->prefix('keranjang')->name('keranjang.')->group(function () {

    Route::get('/', 'index')->name('index');
    Route::post('/tambah/{produk}', 'tambah')->name('tambah');
    Route::patch('/{produk}', 'ubah')->name('ubah');
    Route::delete('/{produk}', 'hapus')->name('hapus');
    Route::delete('/', 'kosongkan')->name('kosongkan');
});
Route::controller(CheckoutController::class)
    ->prefix('checkout')
    ->name('checkout.')
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/', 'proses')->name('proses');

        Route::get('/selesai/{pesanan:kode_pesanan}', 'selesai')
            ->name('selesai');

        Route::get('/belum-bayar/{pesanan:kode_pesanan}', 'belumBayar')
            ->name('belum_bayar');

        Route::post('/bayar/{pesanan:kode_pesanan}', 'bayar')
            ->middleware('throttle:5,1')
            ->name('bayar');

        // POST karena bisa mengubah basis data; throttle karena setiap
        // tekanan tombol menjadi satu panggilan ke Midtrans
        Route::post('/periksa-bayar/{pesanan:kode_pesanan}', 'periksaBayar')
            ->middleware('throttle:5,1')
            ->name('periksa');
    });

// ---------- Ongkos kirim (Pertemuan 11) ----------
Route::controller(OngkirController::class)
    ->prefix('ongkir')
    ->name('ongkir.')
    ->middleware('throttle:30,1')
    ->group(function () {
        Route::get('/kota/{provinsi}', 'kota')->whereNumber('provinsi')->name('kota');
        Route::get('/kecamatan/{kota}', 'kecamatan')->whereNumber('kota')->name('kecamatan');
        Route::post('/hitung', 'hitung')->name('hitung');
    });
