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

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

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

// Gallery
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
