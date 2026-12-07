<?php

use App\Enums\Role;
use App\Http\Controllers\Admin\ActivityLogController as AdminLog;
use App\Http\Controllers\Admin\ArticleController as AdminArticle;
use App\Http\Controllers\Admin\BackupController as AdminBackup;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipment;
use App\Http\Controllers\Admin\ExportController as AdminExport;
use App\Http\Controllers\Admin\PackageController as AdminPackage;
use App\Http\Controllers\Admin\SettingController as AdminSetting;
use App\Http\Controllers\Admin\SystemDashboardController as AdminSystemDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\VoucherController as AdminVoucher;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\CatalogController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\StaticPageController;
use App\Http\Controllers\Public\TrackController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Staff\ReservationController as StaffReservation;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\ReservationController;
use App\Http\Controllers\User\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/katalog', [CatalogController::class, 'index'])->name('public.catalog');
Route::get('/artikel', [ArticleController::class, 'index'])->name('public.articles');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('public.article.show');
Route::get('/tentang', [AboutController::class, 'index'])->name('public.about');
Route::get('/{page:slug}', [StaticPageController::class, 'show'])
    ->where('page', 'syarat-ketentuan|kebijakan-privasi')
    ->name('public.static');

Route::get('/cek-reservasi', [TrackController::class, 'create'])->name('public.track');
Route::post('/cek-reservasi', [TrackController::class, 'show'])->middleware('throttle:20,1')->name('public.track.show');

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    return match (true) {
        $role->hasAtLeast(Role::Admin) => redirect()->route('admin.dashboard'),
        $role->hasAtLeast(Role::Staff) => redirect()->route('staff.dashboard'),
        default => redirect()->route('user.dashboard'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservation.form');
    Route::post('/reservasi/cek', [ReservationController::class, 'check'])->middleware('throttle:10,1')->name('reservation.check');
    Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservation.store');
    Route::get('/reservasi/{booking}/pembayaran', [ReservationController::class, 'payment'])->name('reservation.payment');
    Route::post('/reservasi/{booking}/bayar', [ReservationController::class, 'pay'])->name('reservation.pay');
    Route::post('/reservasi/{booking}/voucher', [ReservationController::class, 'applyVoucher'])->name('reservation.voucher');
    Route::delete('/reservasi/{booking}/voucher', [ReservationController::class, 'removeVoucher'])->name('reservation.voucher.remove');
    Route::post('/reservasi/{booking}/batal', [ReservationController::class, 'requestCancellation'])->name('reservation.cancel');
    Route::get('/reservasi/{booking}', [ReservationController::class, 'show'])->name('reservation.show');
    Route::get('/riwayat', [ReservationController::class, 'history'])->name('reservation.history');
    Route::get('/ulasan', [ReviewController::class, 'index'])->name('review.index');
    Route::post('/ulasan', [ReviewController::class, 'store'])->name('review.store');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', StaffDashboard::class)->name('dashboard');
    Route::get('/reservasi', [StaffReservation::class, 'index'])->name('reservation.index');
    Route::get('/reservasi/{booking}', [StaffReservation::class, 'show'])->name('reservation.show');
    Route::post('/reservasi/{booking}/konfirmasi', [StaffReservation::class, 'confirm'])->name('reservation.confirm');
    Route::post('/reservasi/{booking}/tolak', [StaffReservation::class, 'reject'])->name('reservation.reject');
    Route::post('/reservasi/{booking}/selesai', [StaffReservation::class, 'complete'])->name('reservation.complete');
    Route::post('/reservasi/{booking}/batal/setujui', [StaffReservation::class, 'approveCancellation'])->name('reservation.cancel.approve');
    Route::post('/reservasi/{booking}/batal/tolak', [StaffReservation::class, 'rejectCancellation'])->name('reservation.cancel.reject');
    Route::post('/pembayaran/{payment}/verifikasi', [StaffReservation::class, 'verifyPayment'])->name('payment.verify');
    Route::post('/pembayaran/{payment}/tolak', [StaffReservation::class, 'rejectPayment'])->name('payment.reject');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboard::class)->name('dashboard');

    Route::resource('kategori', AdminCategory::class)
        ->parameters(['kategori' => 'category'])
        ->names('category')
        ->except(['show']);

    Route::resource('alat', AdminEquipment::class)
        ->parameters(['alat' => 'equipment'])
        ->names('equipment')
        ->except(['show']);
    Route::delete('/alat/{equipment}/gambar/{image}', [AdminEquipment::class, 'destroyImage'])->name('equipment.image.destroy');

    Route::resource('paket', AdminPackage::class)
        ->parameters(['paket' => 'package'])
        ->names('package')
        ->except(['show']);

    Route::resource('artikel', AdminArticle::class)
        ->parameters(['artikel' => 'article'])
        ->names('article')
        ->except(['show']);

    Route::resource('voucher', AdminVoucher::class)
        ->parameters(['voucher' => 'voucher'])
        ->names('voucher')
        ->except(['show']);

    Route::get('/pengguna', [AdminUser::class, 'index'])->name('user.index');
    Route::patch('/pengguna/{user}/status', [AdminUser::class, 'toggleStatus'])->name('user.status');
    Route::patch('/pengguna/{user}/role', [AdminUser::class, 'updateRole'])->name('user.role');

    Route::get('/sistem', AdminSystemDashboard::class)->name('system.dashboard');
    Route::get('/log', [AdminLog::class, 'index'])->name('log.index');
    Route::get('/pengaturan', [AdminSetting::class, 'edit'])->name('settings.edit');
    Route::patch('/pengaturan', [AdminSetting::class, 'update'])->name('settings.update');
    Route::get('/ekspor', [AdminExport::class, 'index'])->name('export.index');
    Route::get('/ekspor/reservasi', [AdminExport::class, 'bookings'])->name('export.bookings');
    Route::get('/ekspor/reservasi/pdf', [AdminExport::class, 'bookingsPdf'])->name('export.bookings.pdf');
    Route::get('/ekspor/pengguna', [AdminExport::class, 'users'])->name('export.users');
    Route::post('/backup', [AdminBackup::class, 'store'])->middleware('throttle:5,1')->name('backup.store');
    Route::get('/backup', [AdminBackup::class, 'index'])->name('backup.index');
    Route::delete('/backup/{filename}', [AdminBackup::class, 'destroy'])->name('backup.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/profile/2fa', [ProfileController::class, 'enableTwoFactor'])->name('profile.2fa.enable');
    Route::delete('/profile/2fa', [ProfileController::class, 'disableTwoFactor'])->name('profile.2fa.disable');
    Route::post('/profile/2fa/verify', [ProfileController::class, 'confirmTwoFactor'])->name('profile.2fa.confirm');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});

require __DIR__.'/auth.php';
