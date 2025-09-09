<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::controller(WebController::class)->group(function () {
    Route::get('/', 'index')->name('/');
    Route::get('/service', 'service')->name('service');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/about', 'about')->name('about');
    Route::get('/career', 'career')->name('career');
    Route::get('/job/{id}', 'job')->name('job');
    Route::post('/send-contact-mail', [WebController::class, 'sendContactMail'])->name('send.contact.mail');
    Route::post('/careers/apply', action: [WebController::class, 'apply'])->name('career.apply');

});


Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'userMiddleware'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
});

Route::middleware(['auth', 'adminMiddleware'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboardd');

    Route::prefix('career')->controller(CareerController::class)->group(function () {
        Route::get('/all', 'index')->name('career.index');
        Route::get('/create', 'create')->name('career.create');
        Route::post('/store', 'store')->name('career.store');
        Route::get('/edit/{id}', 'edit')->name('career.edit');
        Route::put('/update/{id}', 'update')->name('career.update');
        Route::get('/delete/{id}', 'destroy')->name('career.delete');

    });

    Route::prefix('user')->controller(UserAdminController::class)->group(function () {
        Route::get('/all', 'index')->name('user.index');
        Route::get('/create', 'create')->name('user.create');
        Route::post('/store', 'store')->name('user.store');
        Route::get('/edit/{id}', 'edit')->name('user.edit');
        Route::put('/update/{id}', 'update')->name('user.update');
        Route::get('/delete/{id}', 'destroy')->name('user.delete');

    });

});