<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/nos-voitures', [CarController::class, 'index'])->name('cars.index');
Route::get('/nos-voitures/{car}', [CarController::class, 'show'])->name('cars.show');

/*
|--------------------------------------------------------------------------
| Routes client (authentifié)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'active'])
    ->name('dashboard');

Route::middleware(['auth', 'active'])->group(function (): void {
    // Catalogue -> réservation
    Route::get('/reservations/creer', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/reservations', [BookingController::class, 'store'])->name('bookings.store');

    Route::get('/mes-reservations', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/mes-reservations/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/mes-reservations/{booking}/annuler', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/mes-reservations/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::post('/mes-reservations/{booking}/avis', [ReviewController::class, 'store'])->name('reviews.store');

    // Espace client
    Route::get('/mon-profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/mon-profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/mon-profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes administrateur
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('cars', AdminCarController::class);
    Route::delete('cars/{car}/images/{image}', [AdminCarController::class, 'destroyImage'])->name('cars.images.destroy');

    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::put('bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
    Route::post('bookings/{booking}/confirm', [AdminBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::post('users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/create', [AdminPaymentController::class, 'create'])->name('payments.create');
    Route::post('payments', [AdminPaymentController::class, 'store'])->name('payments.store');
    Route::post('payments/{payment}/paid', [AdminPaymentController::class, 'markAsPaid'])->name('payments.paid');
    Route::post('payments/{payment}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');

    Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
});

require __DIR__.'/auth.php';
