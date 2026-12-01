<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// --- HALAMAN UTAMA ---
Route::get('/', fn() => view('index'));
Route::get('/pilih-akses', fn() => view('pilih_role'));

// --- AREA PELANGGAN ---
Route::get('/login', fn() => view('pelanggan.login'))->name('login.pelanggan');
Route::get('/register', fn() => view('pelanggan.register'));
Route::post('/simpan-register', [AuthController::class, 'simpanRegister']);
Route::post('/proses-login-pelanggan', [AuthController::class, 'prosesLoginPelanggan']);

// Semua route pelanggan yang butuh login
Route::middleware(['cek.pelanggan'])->group(function () {
    Route::get('/dashboard-pelanggan', function () {$produk = \App\Models\Produk::where('status', 'Tersedia')->get(); return view('pelanggan.pesanan', compact('produk'));});
    Route::get('/riwayat-pesanan', [PesananController::class, 'riwayatPesanan'])->name('riwayat.pesanan');
    Route::get('/informasi-diskon', [AdminController::class, 'informasiDiskon'])->name('pelanggan.diskon');
    Route::get('/daftar-produk', [PesananController::class, 'katalog'])->name('pelanggan.katalog');
    Route::get('/feedback-pelanggan', fn() => view('pelanggan.feedback'));
    Route::get('/profile-pelanggan', fn() => view('pelanggan.profile'));
    Route::get('/pesanan', fn() => view('pelanggan.pesanan'))->name('halaman.pesanan');
    Route::post('/simpan-pesanan', [PesananController::class, 'simpanPesanan'])->name('simpan.pesanan');
    Route::get('/pembayaran/{id}', [PesananController::class, 'halamanBayar'])->name('halaman.bayar');
    Route::post('/upload-bukti/{id}', [PesananController::class, 'uploadBukti'])->name('upload.bukti');
    Route::get('/cek-voucher-manual', [PesananController::class, 'cekVoucher'])->name('pelanggan.cek.voucher');
    Route::post('/pelanggan/feedback-simpan', [PesananController::class, 'simpanFeedbackPelanggan'])->name('pelanggan.simpan.feedback');
    Route::get('/feedback/{id_pesanan}', [PesananController::class, 'formFeedback'])->name('feedback.form');
    Route::get('/profile-pelanggan', [ProfileController::class, 'index'])->name('profile.pelanggan');
    Route::put('/profile-update', [ProfileController::class, 'updateProfil'])->name('profile.update');
    Route::put('/profile-password', [ProfileController::class, 'gantiPassword'])->name('profile.password');
});

// --- AREA MITRA ---
Route::get('/login-mitra', fn() => view('mitra.login_mitra'))->name('login.mitra');
Route::post('/proses-login-mitra', [AuthController::class, 'prosesLoginMitra']);

// Semua route mitra yang butuh login
Route::middleware(['cek.mitra'])->group(function () {
    Route::get('/dashboard-mitra', [\App\Http\Controllers\MitraController::class, 'dashboardGrosir']);
    Route::get('/riwayat-mitra', [MitraController::class, 'riwayatMitra'])->name('riwayat.mitra');
    Route::get('/diskon-mitra', [MitraController::class, 'indexDiskonMitra'])->name('mitra.diskon');
    Route::post('/cek-voucher-mitra-order', [App\Http\Controllers\MitraController::class, 'cekVoucherMitra'])->name('mitra.cek.voucher');
    Route::get('/katalog-mitra', [MitraController::class, 'katalogMitra'])->name('mitra.katalog');
    Route::get('/feedback-mitra', fn() => view('mitra.feedback_mitra'));
    Route::get('/profile-mitra', fn() => view('mitra.profile_mitra'));
    Route::post('/simpan-pesanan-mitra', [MitraController::class, 'simpanPesananMitra']);
    Route::get('/bayar-mitra/{id}', [MitraController::class, 'halamanBayarMitra'])->name('halaman.bayar.mitra');
    Route::post('/upload-bukti-mitra/{id}', [MitraController::class, 'uploadBuktiMitra']);
    Route::get('/laporan-stok', [App\Http\Controllers\MitraController::class, 'halamanLaporanStok']);    Route::post('/simpan-laporan-stok', [MitraController::class, 'simpanLaporanStok'])->name('mitra.simpan.laporan');
    Route::get('/feedback-mitra/{id_pesanan}', [MitraController::class, 'formFeedback'])->name('feedback.mitra.form');
    Route::post('/feedback-mitra', [MitraController::class, 'simpanFeedback'])->name('feedback.mitra.simpan');
    Route::get('/profile-mitra', [MitraController::class, 'profileMitra'])->name('profile.mitra');
    Route::put('/mitra/ganti-password', [MitraController::class, 'gantiPasswordMitra'])->name('mitra.ganti.password');
});

// --- AREA ADMIN ---
Route::get('/admin', fn() => view('admin.login_admin'));
Route::post('/proses-login-admin', [AuthController::class, 'prosesLoginAdmin']);

// Semua route admin yang butuh login
Route::middleware(['cek.admin'])->group(function () {
    Route::get('/index-admin', fn() => view('admin.dashboard_admin'));
    Route::get('/admin/dashboard/print', [AdminController::class, 'printDashboard'])->name('admin.dashboard.print');
    Route::get('/admin/dashboard-data', [AdminController::class, 'getDashboardData'])->name('admin.dashboard.data');
    Route::get('/manajemen-user', [AdminController::class, 'manajemenUser'])->name('admin.manajemen.user');
    Route::post('/admin/simpan-pengelola', [App\Http\Controllers\AdminController::class, 'simpanPengelola'])->name('admin.simpan.pengelola');
    Route::delete('/admin/hapus-user/{id}', [App\Http\Controllers\AdminController::class, 'hapusUser'])->name('admin.hapus.user');
    Route::put('/admin/update-pengelola/{id}', [App\Http\Controllers\AdminController::class, 'updatePengelola'])->name('admin.update.pengelola');
    Route::put('/admin/update-mitra/{id}', [AdminController::class, 'updateMitra'])->name('admin.update.mitra');
    Route::delete('/admin/hapus-mitra/{id}', [AdminController::class, 'hapusMitra'])->name('admin.hapus.mitra');
    Route::delete('/admin/hapus-pelanggan/{id}', [AdminController::class, 'hapusPelanggan'])->name('admin.hapus.pelanggan');
    Route::post('/admin/simpan-mitra', [AdminController::class, 'simpanMitra'])->name('admin.simpan.mitra');
    Route::get('/info-diskon', [AdminController::class, 'pengaturanDiskon'])->name('admin.diskon');
    Route::get('/info-diskon/refresh', [AdminController::class, 'refreshDiskon'])->name('admin.diskon.refresh');
    Route::post('/admin/update-promo/{id}', [AdminController::class, 'updatePromo'])->name('admin.update.promo');
    Route::get('/voucher-admin', [AdminController::class, 'voucherAdmin'])->name('admin.voucher');
    Route::post('/simpan-voucher', [AdminController::class, 'simpanVoucher'])->name('admin.simpan.voucher');
    Route::post('/admin/voucher-update/{id}', [AdminController::class, 'updateVoucher'])->name('admin.update.voucher');
    Route::delete('/admin/voucher-hapus/{id}', [AdminController::class, 'hapusVoucher'])->name('admin.hapus.voucher');
    Route::get('/produk-admin', [AdminController::class, 'produkAdmin'])->name('admin.produk');
    Route::post('/produk-simpan', [AdminController::class, 'simpanProduk'])->name('admin.simpan.produk');
    Route::put('/produk-update/{id}', [AdminController::class, 'updateProduk'])->name('admin.update.produk');
    Route::delete('/produk-hapus/{id}', [AdminController::class, 'hapusProduk'])->name('admin.hapus.produk');
    Route::get('/pesanan-admin', [PesananController::class, 'indexAdmin'])->name('admin.pesanan.index');
    Route::post('/update-status-pesanan/{id}', [PesananController::class, 'updateStatus'])->name('admin.update.status');
    Route::get('/feedback-admin', [PesananController::class, 'feedbackPelangganAdmin'])->name('admin.feedback.pelanggan');
    Route::get('/stok-mitra-admin', [MitraController::class, 'stokMitraAdmin'])->name('admin.stok.mitra');
    Route::post('/admin/konfirmasi-stok/{id}', [MitraController::class, 'konfirmasiStok'])->name('admin.konfirmasi.stok');
    Route::get('/feedback-mitra-admin', [MitraController::class, 'feedbackMitraAdmin'])->name('admin.feedback');
    Route::get('/pesanan-mitra-admin', [MitraController::class, 'indexAdminMitra'])->name('pesanan.mitra.admin');
    Route::get('/info-diskon-mitra-admin', [MitraController::class, 'diskonMitraAdmin'])->name('admin.diskon.mitra');
    Route::post('/admin/update-promo-mitra/{id}', [MitraController::class, 'updatePromoMitra'])->name('admin.update.promo.mitra');
    Route::post('/admin/voucher-simpan-mitra', [MitraController::class, 'simpanVoucherMitra'])->name('admin.simpan.voucher.mitra');
    Route::post('/admin/voucher-update-mitra/{id}', [MitraController::class, 'updateVoucherMitra'])->name('admin.update.voucher.mitra');
    Route::delete('/admin/voucher-hapus-mitra/{id}', [MitraController::class, 'hapusVoucherMitra'])->name('admin.hapus.voucher.mitra');
    Route::get('/info-diskon-mitra-admin/refresh', [MitraController::class, 'refreshDiskonMitra'])->name('admin.diskon.mitra.refresh');
    Route::get('/voucher-mitra-admin', [MitraController::class, 'voucherMitraAdmin'])->name('admin.voucher.mitra');
    Route::get('/produk-mitra-admin', [MitraController::class, 'produkMitraAdmin'])->name('admin.produk.mitra');
    Route::delete('/admin/produk-mitra-hapus/{id}', [AdminController::class, 'hapusProdukMitra'])->name('admin.hapus.produk.mitra');
    Route::post('/produk-mitra-simpan', [AdminController::class, 'simpanProdukMitra'])->name('admin.simpan.produk.mitra');
    Route::put('/admin/update-harga-grosir/{id}', [AdminController::class, 'updateHargaGrosir'])->name('admin.update.harga');
    Route::prefix('admin')->group(function () {
        Route::get('/monitoring-mitra', [MitraController::class, 'indexAdminMitra']);
        Route::post('/update-status-mitra/{id}', [MitraController::class, 'updateStatusMitra'])->name('update-status-mitra');
    });
});

// --- LOGOUT ---
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/logout-admin', [AuthController::class, 'logoutAdmin']);