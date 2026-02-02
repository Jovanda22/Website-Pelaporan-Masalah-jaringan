<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SystemCheckController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'))->name('welcome');
Route::get('/system-check', [SystemCheckController::class, 'index'])->name('system.check');

/*
|--------------------------------------------------------------------------
| Auth (Custom)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard role-based
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->name('dashboard.admin')
        ->middleware('role:admin');

    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->name('dashboard.user')
        ->middleware('role:user');

    // Profil
    Route::get('/profil', fn () => view('profil'))->name('profil');
    Route::put('/profil/update', [ProfileController::class, 'update'])->name('profil.update');

    // Notifikasi
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsReadAndRedirect'])
        ->name('notifications.read');

    /*
    |--------------------------------------------------------------------------
    | Laporan (User)
    |--------------------------------------------------------------------------
    */
    Route::patch('/laporan/{laporan}/batalkan', [LaporanController::class, 'batalkan'])
        ->name('laporan.batalkan');

    Route::resource('laporan', LaporanController::class);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Kelola Laporan (DISATUKAN dengan halaman data + filter + PDF)
        |--------------------------------------------------------------------------
        | /admin/laporan          -> AdminController@data
        | /admin/laporan/pdf      -> AdminController@exportPdf
        | /admin/laporan/{id}/status -> AdminController@updateStatus
        */
        Route::get('/laporan', [AdminController::class, 'data'])->name('laporan');
        Route::get('/laporan/pdf', [AdminController::class, 'exportPdf'])->name('laporan.pdf');

        Route::patch('/laporan/{id}/status', [AdminController::class, 'updateStatus'])
            ->name('laporan.updateStatus');

        /*
        |--------------------------------------------------------------------------
        | Manajemen User
        |--------------------------------------------------------------------------
        */
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });

/*
|--------------------------------------------------------------------------
| Misc (Local only)
|--------------------------------------------------------------------------
*/
if (app()->environment('local')) {
    Route::get('/test-email', function () {
        Mail::raw('Tes kirim email dari Laravel.', function ($message) {
            $message->to('email_admin@gmail.com')->subject('Tes Email');
        });

        return 'Email terkirim (cek inbox/spam)';
    });
}
