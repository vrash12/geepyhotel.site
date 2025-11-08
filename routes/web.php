<?php
// routes/web.php
/** Public pages, auth area, guest booking + payments, and admin/staff panels. */

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomsController;

// Guest booking
use App\Http\Controllers\Guest\ReservationController as GuestReservationController;
use App\Http\Controllers\Guest\PaymentController     as GuestPaymentController;

// Staff desk + admin-only CRUD
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomController        as AdminRoomController;
use App\Http\Controllers\Admin\UserController        as AdminUserController;

// Optional (only if you added Rate Management feature)
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\RateOverrideController;

// Role gate (class-based to avoid alias issues)
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome');
Route::view('/about', 'about')->name('about');

// Rooms browse/list (homepage CTA + navbar)
Route::get('/rooms', [RoomsController::class, 'index'])->name('rooms.index');

/*
|--------------------------------------------------------------------------
| Authenticated Area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Role-based dashboard (admin / receptionist / guest)
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile (info / password / delete)
    Route::get('/profile',            [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile',         [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Guest-only booking flow
    |--------------------------------------------------------------------------
    | Provides: guest.reservations.index/create/store/show
    | Plus:     guest.reservations.payments.store (guest adds a payment)
    */
    Route::prefix('guest')
        ->name('guest.')
        ->middleware(RoleMiddleware::class . ':guest')
        ->group(function () {
            Route::resource('reservations', GuestReservationController::class)
                ->only(['index','create','store','show']);

            // Guest can record a payment for their own reservation
            Route::post('reservations/{reservation}/payments', [GuestPaymentController::class, 'store'])
                ->name('reservations.payments.store');
        });

    /*
    |--------------------------------------------------------------------------
    | Staff (Admin & Receptionist) — Reservations desk
    |--------------------------------------------------------------------------
    | Receptionists and Admins can view/manage reservation lifecycle.
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(RoleMiddleware::class . ':admin,receptionist')
        ->group(function () {
            Route::get('reservations',                             [AdminReservationController::class, 'index'])->name('reservations.index');
            Route::get('reservations/{reservation}',               [AdminReservationController::class, 'show'])->name('reservations.show');
            Route::patch('reservations/{reservation}/confirm',     [AdminReservationController::class, 'confirm'])->name('reservations.confirm');
            Route::patch('reservations/{reservation}/check-in',    [AdminReservationController::class, 'checkIn'])->name('reservations.checkin');
            Route::patch('reservations/{reservation}/check-out',   [AdminReservationController::class, 'checkOut'])->name('reservations.checkout');
            Route::patch('reservations/{reservation}/cancel',      [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
        });

    /*
    |--------------------------------------------------------------------------
    | Admin-only — Rooms & Users (+ optional Rate Management)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(RoleMiddleware::class . ':admin')
        ->group(function () {
            // Rooms CRUD (no show)
            Route::resource('rooms', AdminRoomController::class)->except(['show']);

            // Users CRUD (no show)
            Route::resource('users', AdminUserController::class)->except(['show']);

            // Optional: Rate Management (only register if controllers exist)
            if (class_exists(RateController::class)) {
                Route::resource('rates', RateController::class)->except(['show']);
            }
            if (class_exists(RateOverrideController::class)) {
                Route::get('rate-overrides',                 [RateOverrideController::class, 'index'])->name('rate_overrides.index');
                Route::post('rate-overrides/bulk',           [RateOverrideController::class, 'bulkStore'])->name('rate_overrides.bulkStore');
                Route::delete('rate-overrides/{override}',   [RateOverrideController::class, 'destroy'])->name('rate_overrides.destroy');
            }
        });
});

/*
|--------------------------------------------------------------------------
| Auth routes (login/register/etc.)
|--------------------------------------------------------------------------
| Keep this if you’re using Breeze/Jetstream/Fortify scaffolding.
*/
if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}
