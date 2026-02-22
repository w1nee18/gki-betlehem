<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\FunctionaryController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\GalleryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

use App\Http\Controllers\AuthController;

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// About
Route::prefix('about')->name('about.')->group(function () {
    Route::get('/history', [AboutController::class, 'history'])->name('history');
    Route::get('/mission', [AboutController::class, 'mission'])->name('mission');
});

// Functionaries
Route::prefix('functionaries')->name('functionaries.')->group(function () {
    Route::get('/phmj', [FunctionaryController::class, 'phmj'])->name('phmj');
    Route::get('/categorical', [FunctionaryController::class, 'categorical'])->name('categorical');
    Route::get('/coordinator', [FunctionaryController::class, 'coordinator'])->name('coordinator');
    Route::get('/missionary', [FunctionaryController::class, 'missionary'])->name('missionary');
});

// Informations
Route::prefix('informations')->name('informations.')->group(function () {
    Route::get('/catechism', [InformationController::class, 'catechism'])->name('catechism');
    Route::get('/donation', [InformationController::class, 'donation'])->name('donation');
    Route::get('/schedule', [InformationController::class, 'schedule'])->name('schedule');
    Route::get('/service', [InformationController::class, 'service'])->name('service');
});

// Downloads
Route::prefix('downloads')->name('downloads.')->group(function () {
    Route::get('/form', [DownloadController::class, 'form'])->name('form');
    Route::get('/news', [DownloadController::class, 'news'])->name('news');
    Route::get('/worship', [DownloadController::class, 'worship'])->name('worship');
});

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\KategorialController;
use App\Http\Controllers\Admin\PhmjController;
use App\Http\Controllers\Admin\PhmjJabatanController;
use App\Http\Controllers\Admin\KebaktianController;
use App\Http\Controllers\Admin\RoleController;

// Admin Panel (Dilindungi sistem login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard — bisa diakses semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Admin — Manajemen User
    Route::middleware('role:Admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show']);
    });

    // Khusus Sekretaris — CRUD Data Operasional
    Route::middleware('role:Sekretaris')->group(function () {
        Route::resource('konten', KontenController::class)->except(['show']);
        Route::resource('kategorial', KategorialController::class)->except(['show']);
        Route::resource('phmj', PhmjController::class)->except(['show']);
        Route::resource('phmj-jabatan', PhmjJabatanController::class)->except(['show']);
        Route::resource('kebaktian', KebaktianController::class)->except(['show']);
        Route::resource('role', RoleController::class)->except(['show']);
    });
});

// Gallery
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
