<?php
// routes/web.php
/** Public pages, auth area, guest booking + payments, OTP verify, and admin/staff panels. */

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomsController;

// Guest booking
use App\Http\Controllers\Guest\ReservationController as GuestReservationController;
use App\Http\Controllers\Guest\PaymentController     as GuestPaymentController;
use App\Http\Controllers\Guest\FeedbackController    as GuestFeedbackController; // Post-stay feedback (guest)

// Reception (front desk)
use App\Http\Controllers\Receptionist\ReservationController as ReceptionistReservationController;

// Staff desk + admin-only CRUD
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomController        as AdminRoomController;
use App\Http\Controllers\Admin\UserController        as AdminUserController;
use App\Http\Controllers\Admin\FeedbackController    as AdminFeedbackController; // Feedback review (staff)
use App\Http\Controllers\Admin\HousekeepingTaskController;                       // Housekeeping management (staff)

// Optional (only if you added Rate Management feature)
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\RateOverrideController;

// OTP verification
use App\Http\Controllers\Auth\VerifyOtpController;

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
| Auth + Email OTP (unauthenticated)
|--------------------------------------------------------------------------
| After registration we redirect here to verify the 6-digit code.
*/
Route::middleware('guest')->group(function () {
    Route::get('/verify-otp',          [VerifyOtpController::class, 'show'])->name('auth.verify.show');
    Route::post('/verify-otp',         [VerifyOtpController::class, 'verify'])->name('auth.verify.process');
    Route::post('/verify-otp/resend',  [VerifyOtpController::class, 'resend'])->name('auth.verify.resend');
});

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
    | And:      guest.reservations.feedback.create/store (post-stay feedback)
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

            // Post-stay feedback (one per reservation, only after checkout)
            Route::get('reservations/{reservation}/feedback', [GuestFeedbackController::class, 'create'])
                ->name('reservations.feedback.create');
            Route::post('reservations/{reservation}/feedback', [GuestFeedbackController::class, 'store'])
                ->name('reservations.feedback.store');
        });

    /*
    |--------------------------------------------------------------------------
    | Reception (Admin & Receptionist) — Front desk + Walk-ins
    |--------------------------------------------------------------------------
    */
    Route::prefix('reception')
        ->name('reception.')
        ->middleware(RoleMiddleware::class . ':admin,receptionist')
        ->group(function () {
            Route::get('reservations', [ReceptionistReservationController::class, 'index'])->name('reservations.index');
            Route::patch('reservations/{reservation}/status', [ReceptionistReservationController::class, 'updateStatus'])->name('reservations.status');

            // Walk-ins
            Route::get('walk-ins/create', [ReceptionistReservationController::class, 'createWalkIn'])->name('walkins.create');
            Route::post('walk-ins',       [ReceptionistReservationController::class, 'storeWalkIn'])->name('walkins.store');
        });

    /*
    |--------------------------------------------------------------------------
    | Staff (Admin & Receptionist) — Reservations desk + Feedback review + Housekeeping
    |--------------------------------------------------------------------------
    | Receptionists and Admins can view/manage reservation lifecycle, review feedback,
    | and manage housekeeping tasks.
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(RoleMiddleware::class . ':admin,receptionist')
        ->group(function () {
            // Reservations desk
            Route::get('reservations',                           [AdminReservationController::class, 'index'])->name('reservations.index');
            Route::get('reservations/{reservation}',             [AdminReservationController::class, 'show'])->name('reservations.show');
            Route::patch('reservations/{reservation}/confirm',   [AdminReservationController::class, 'confirm'])->name('reservations.confirm');
            Route::patch('reservations/{reservation}/check-in',  [AdminReservationController::class, 'checkIn'])->name('reservations.checkin');
            Route::patch('reservations/{reservation}/check-out', [AdminReservationController::class, 'checkOut'])->name('reservations.checkout');
            Route::patch('reservations/{reservation}/cancel',    [AdminReservationController::class, 'cancel'])->name('reservations.cancel');

            // Feedback review (staff)
            Route::get('feedback',            [AdminFeedbackController::class, 'index'])->name('feedback.index');
            Route::get('feedback/{feedback}', [AdminFeedbackController::class, 'show'])->name('feedback.show');

            // Housekeeping management
            Route::prefix('housekeeping')->name('housekeeping.')->group(function () {
                Route::get('/',        [HousekeepingTaskController::class, 'index'])->name('index');
                Route::post('/',       [HousekeepingTaskController::class, 'store'])->name('store');
                Route::patch('{task}', [HousekeepingTaskController::class, 'update'])->name('update');
                Route::delete('{task}',[HousekeepingTaskController::class, 'destroy'])->name('destroy');
            });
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
                Route::get('rate-overrides',               [RateOverrideController::class, 'index'])->name('rate_overrides.index');
                Route::post('rate-overrides/bulk',         [RateOverrideController::class, 'bulkStore'])->name('rate_overrides.bulkStore');
                Route::delete('rate-overrides/{override}', [RateOverrideController::class, 'destroy'])->name('rate_overrides.destroy');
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
