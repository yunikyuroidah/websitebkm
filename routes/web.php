<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PerizinanController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDataCompanyController;
use App\Http\Controllers\Admin\AdminPaketController;
use App\Http\Controllers\Admin\AdminDokumentasiController;
use App\Http\Controllers\Admin\AdminTestimoniController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\AdminActivityLogController;

// Ambil konfigurasi domain admin dari .env
$adminDomain = config('app.admin_domain');


// ==========================================
// 1. ADMIN ROUTES (WAJIB DITARUH DI ATAS)
// ==========================================
$adminPanelRoutes = function (): void {
    Route::prefix('admin')->middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard')->middleware('role:Admin,SuperAdmin');
        
         Route::get('/super-dashboard', [SuperAdminDashboardController::class, 'index'])
            ->name('admin.super-dashboard')
            ->middleware('role:SuperAdmin');

        // Login Attempts Management (SuperAdmin only)
        Route::get('/login-attempts', [LoginAttemptController::class, 'index'])
            ->name('admin.login-attempts.index')
            ->middleware('role:SuperAdmin');
        Route::delete('/login-attempts/{loginAttempt}', [LoginAttemptController::class, 'destroy'])
            ->name('admin.login-attempts.destroy')
            ->middleware('role:SuperAdmin');
        Route::post('/login-attempts/destroy-all', [LoginAttemptController::class, 'destroyAll'])
            ->name('admin.login-attempts.destroy-all')
            ->middleware('role:SuperAdmin');

        // Analytics API
        Route::get('/api/visitors/by-month', [\App\Http\Controllers\Admin\AnalyticsController::class, 'visitorsByMonth'])->name('admin.api.visitors.by-month')->middleware('role:Admin,SuperAdmin');

        // Data Company
        Route::get('/data-company', [AdminDataCompanyController::class, 'edit'])->name('admin.data-company.edit')->middleware('role:Admin,SuperAdmin');
        Route::put('/data-company', [AdminDataCompanyController::class, 'update'])->name('admin.data-company.update')->middleware('role:Admin,SuperAdmin');

        // Paket CRUD
        Route::get('/paket', [AdminPaketController::class, 'index'])->name('admin.paket.index')->middleware('role:Admin,SuperAdmin');
        Route::get('/paket/create', [AdminPaketController::class, 'create'])->name('admin.paket.create')->middleware('role:Admin,SuperAdmin');
        Route::post('/paket', [AdminPaketController::class, 'store'])->name('admin.paket.store')->middleware('role:Admin,SuperAdmin');
        Route::get('/paket/{paket}/edit', [AdminPaketController::class, 'edit'])->name('admin.paket.edit')->middleware('role:Admin,SuperAdmin');
        Route::put('/paket/{paket}', [AdminPaketController::class, 'update'])->name('admin.paket.update')->middleware('role:Admin,SuperAdmin');
        Route::delete('/paket/{paket}', [AdminPaketController::class, 'destroy'])->name('admin.paket.destroy')->middleware('role:Admin,SuperAdmin');
        Route::post('/paket/bulk-destroy', [AdminPaketController::class, 'bulkDestroy'])->name('admin.paket.bulkDestroy')->middleware('role:Admin,SuperAdmin');
        Route::patch('/paket/{paket}/toggle-active', [AdminPaketController::class, 'toggleActive'])->name('admin.paket.toggleActive')->middleware('role:Admin,SuperAdmin');

        // Dokumentasi CRUD
        Route::get('/dokumentasi', [AdminDokumentasiController::class, 'index'])->name('admin.dokumentasi.index')->middleware('role:Admin,SuperAdmin');
        Route::get('/dokumentasi/create', [AdminDokumentasiController::class, 'create'])->name('admin.dokumentasi.create')->middleware('role:Admin,SuperAdmin');
        Route::post('/dokumentasi', [AdminDokumentasiController::class, 'store'])->name('admin.dokumentasi.store')->middleware('role:Admin,SuperAdmin');
        Route::get('/dokumentasi/{dokumentasi}/edit', [AdminDokumentasiController::class, 'edit'])->name('admin.dokumentasi.edit')->middleware('role:Admin,SuperAdmin');
        Route::put('/dokumentasi/{dokumentasi}', [AdminDokumentasiController::class, 'update'])->name('admin.dokumentasi.update')->middleware('role:Admin,SuperAdmin');
        Route::delete('/dokumentasi/{dokumentasi}', [AdminDokumentasiController::class, 'destroy'])->name('admin.dokumentasi.destroy')->middleware('role:Admin,SuperAdmin');
        Route::post('/dokumentasi/bulk-destroy', [AdminDokumentasiController::class, 'bulkDestroy'])->name('admin.dokumentasi.bulkDestroy')->middleware('role:Admin,SuperAdmin');

        // Testimoni CRUD
        Route::get('/testimoni', [AdminTestimoniController::class, 'index'])->name('admin.testimoni.index')->middleware('role:Admin,SuperAdmin');
        Route::get('/testimoni/create', [AdminTestimoniController::class, 'create'])->name('admin.testimoni.create')->middleware('role:Admin,SuperAdmin');
        Route::post('/testimoni', [AdminTestimoniController::class, 'store'])->name('admin.testimoni.store')->middleware('role:Admin,SuperAdmin');
        Route::get('/testimoni/{testimonial}/edit', [AdminTestimoniController::class, 'edit'])->name('admin.testimoni.edit')->middleware('role:Admin,SuperAdmin');
        Route::put('/testimoni/{testimonial}', [AdminTestimoniController::class, 'update'])->name('admin.testimoni.update')->middleware('role:Admin,SuperAdmin');
        Route::delete('/testimoni/{testimonial}', [AdminTestimoniController::class, 'destroy'])->name('admin.testimoni.destroy')->middleware('role:Admin,SuperAdmin');
        Route::post('/testimoni/bulk-destroy', [AdminTestimoniController::class, 'bulkDestroy'])->name('admin.testimoni.bulkDestroy')->middleware('role:Admin,SuperAdmin');

        // FAQ CRUD
        Route::get('/faq', [AdminFaqController::class, 'index'])->name('admin.faq.index')->middleware('role:Admin,SuperAdmin');
        Route::get('/faq/create', [AdminFaqController::class, 'create'])->name('admin.faq.create')->middleware('role:Admin,SuperAdmin');
        Route::post('/faq', [AdminFaqController::class, 'store'])->name('admin.faq.store')->middleware('role:Admin,SuperAdmin');
        Route::get('/faq/{faq}/edit', [AdminFaqController::class, 'edit'])->name('admin.faq.edit')->middleware('role:Admin,SuperAdmin');
        Route::put('/faq/{faq}', [AdminFaqController::class, 'update'])->name('admin.faq.update')->middleware('role:Admin,SuperAdmin');
        Route::delete('/faq/{faq}', [AdminFaqController::class, 'destroy'])->name('admin.faq.destroy')->middleware('role:Admin,SuperAdmin');
        Route::post('/faq/bulk-destroy', [AdminFaqController::class, 'bulkDestroy'])->name('admin.faq.bulkDestroy')->middleware('role:Admin,SuperAdmin');

        // Booking CRUD
        Route::get('/booking', [AdminBookingController::class, 'index'])->name('admin.booking.index')->middleware('role:Admin,SuperAdmin');
        Route::get('/booking/create', [AdminBookingController::class, 'create'])->name('admin.booking.create')->middleware('role:Admin,SuperAdmin');
        Route::post('/booking', [AdminBookingController::class, 'store'])->name('admin.booking.store')->middleware('role:Admin,SuperAdmin');
        Route::get('/booking/{booking}/edit', [AdminBookingController::class, 'edit'])->name('admin.booking.edit')->middleware('role:Admin,SuperAdmin');
        Route::put('/booking/{booking}', [AdminBookingController::class, 'update'])->name('admin.booking.update')->middleware('role:Admin,SuperAdmin');
        Route::delete('/booking/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.booking.destroy')->middleware('role:Admin,SuperAdmin');
        Route::post('/booking/bulk-destroy', [AdminBookingController::class, 'bulkDestroy'])->name('admin.booking.bulkDestroy')->middleware('role:Admin,SuperAdmin');
        Route::get('/booking/laporan/bulanan', [AdminBookingController::class, 'monthlyReport'])->name('admin.booking.report')->middleware('role:Admin,SuperAdmin');

        // Riwayat Penggunaan (Sessions)
        Route::get('/riwayat-penggunaan', [AdminSessionController::class, 'index'])->name('admin.riwayat-penggunaan.index')->middleware('role:Admin,SuperAdmin');

        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('admin.activity-logs.index')->middleware('role:Admin,SuperAdmin');
    });
};

if ($adminDomain) {
    Route::domain($adminDomain)->group(function () use ($adminPanelRoutes): void {
        Route::get('/', [AdminAuthController::class, 'showLogin'])->name('admin.login')->middleware('login.block');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post')->middleware('login.block');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        
        Route::get('/login', function () {
            return redirect('/');
        });

        $adminPanelRoutes();
    });
} else {
    Route::get('/login-admin', [AdminAuthController::class, 'showLogin'])->name('admin.login')->middleware('login.block');
    Route::post('/login-admin', [AdminAuthController::class, 'login'])->name('admin.login.post')->middleware('login.block');
    Route::post('/logout-admin', [AdminAuthController::class, 'logout'])->name('admin.logout');

    $adminPanelRoutes();
}


// ==========================================
// 2. PUBLIC ROUTES (WAJIB DITARUH DI BAWAH)
// ==========================================
Route::middleware('record.page')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/perizinan', [PerizinanController::class, 'index'])->name('perizinan');
    Route::get('/perizinan/file', [PerizinanController::class, 'file'])->name('perizinan.file');
    Route::get('/paket', [PaketController::class, 'index'])->name('paket');
    Route::get('/paket/{paket}', [PaketController::class, 'show'])->name('paket.detail');
    Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi');
    Route::get('/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'show'])->name('dokumentasi.detail');
    Route::get('/testimoni', [TestimoniController::class, 'index'])->name('testimoni');
    Route::get('/faq', [FaqController::class, 'index'])->name('faq');
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
});