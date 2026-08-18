<?php

use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('front.index');
})->name('home');

Route::get('/about', function () {
    return view('front.about');
})->name('about');

Route::get('/contact', function () {
    return view('front.contact');
})->name('contact');

Route::get('/movies', function () {
    return view('front.movies');
})->name('movies');

Route::get('/cinemas', function () {
    return view('front.cinemas');
})->name('cinemas');

Route::get('/events', function () {
    return view('front.events');
})->name('events');

Route::get('/news', function () {
    return view('front.news');
})->name('news');

Route::get('/showtime', function () {
    return view('front.showtime');
})->name('showtime');

Route::get('/seat-booking', function () {
    return view('front.seat_booking');
})->name('seat-booking');

Route::get('/booking-type', function () {
    return view('front.booking_type');
})->name('booking-type');

Route::get('/confirmation-screen', function () {
    return view('front.confirmation_screen');
})->name('confirmation-screen');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('back.index');
    })->name('home');

    Route::get('promotions/rows', [PromotionController::class, 'rows'])->name('promotions.rows');

    Route::resource('promotions', PromotionController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
