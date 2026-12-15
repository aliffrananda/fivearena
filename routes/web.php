<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SplitController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---- Customer ----
Route::middleware('auth')->group(function () {
    Route::get('/fields/{field}/book', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/fields/{field}/book', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('booking.pay');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Pengaturan profil
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Member & poin loyalitas
    Route::get('/member', [MemberController::class, 'index'])->name('member');

    // Cari lawan
    Route::get('/lawan', [MatchController::class, 'index'])->name('match.index');
    Route::post('/lawan/{booking}/tantang', [MatchController::class, 'challenge'])->name('match.challenge');
    Route::post('/match-requests/{matchRequest}/accept', [MatchController::class, 'accept'])->name('match.accept');
    Route::post('/match-requests/{matchRequest}/reject', [MatchController::class, 'reject'])->name('match.reject');

    // Patungan
    Route::get('/patungan/{code}', [SplitController::class, 'show'])->name('split.show');
    Route::post('/patungan/{code}/join', [SplitController::class, 'join'])->name('split.join');
    Route::post('/participants/{participant}/paid', [SplitController::class, 'togglePaid'])->name('split.paid');
});

// ---- Admin ----
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('fields', Admin\FieldController::class)->except('show');
    Route::resource('addons', Admin\AddonController::class)->except('show');
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/confirm', [Admin\BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/reject', [Admin\BookingController::class, 'reject'])->name('bookings.reject');
    Route::get('/report', [Admin\ReportController::class, 'index'])->name('report');
});

// Menyajikan file upload (foto lapangan, bukti bayar) tanpa perlu storage:link
Route::get('/storage/{path}', function (string $path) {
    $base = realpath(storage_path('app/public'));
    $file = realpath($base . '/' . $path);
    abort_unless($file && str_starts_with($file, $base) && is_file($file), 404);
    return response()->file($file);
})->where('path', '.*');
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

Route::get('/storage/{path}', function ($path) {
    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return Response::file(Storage::disk('public')->path($path));
})->where('path', '.*');
