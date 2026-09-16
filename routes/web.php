<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\FunctionaryController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterJemaatController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\KategorialController;
use App\Http\Controllers\Admin\PhmjController;
use App\Http\Controllers\Admin\PhmjJabatanController;
use App\Http\Controllers\Admin\KebaktianController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\LaporanKebaktianController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SektorController;
use App\Http\Controllers\Admin\JemaatController;
use App\Http\Controllers\Admin\KategoriKeuanganController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\KategoriInventarisController;
use App\Http\Controllers\Admin\InventarisController;
use App\Http\Controllers\Admin\PengajuanSakramenController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\PermohonanDoaController;

use App\Http\Controllers\Jemaat\SakramenController as JemaatSakramenController;
use App\Http\Controllers\Jemaat\EventController as JemaatEventController;
use App\Http\Controllers\Jemaat\PermohonanDoaController as JemaatPermohonanDoaController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication & Self Registration
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterJemaatController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterJemaatController::class, 'register'])->name('register.post');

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
});

// Informations
Route::prefix('informations')->name('informations.')->group(function () {
    Route::get('/donation', [InformationController::class, 'donation'])->name('donation');
    Route::get('/schedule', [InformationController::class, 'schedule'])->name('schedule');

    Route::get('/news', [InformationController::class, 'news'])->name('news');
    Route::get('/news/{id}', [InformationController::class, 'showNews'])->name('news.show');

    // Pokok Doa Publik
    Route::get('/doa', [InformationController::class, 'doa'])->name('doa');
});

// Downloads
Route::prefix('downloads')->name('downloads.')->group(function () {
    Route::get('/form', [DownloadController::class, 'form'])->name('form');
    Route::get('/news', [DownloadController::class, 'news'])->name('news');
    Route::get('/worship', [DownloadController::class, 'worship'])->name('worship');
});

// Halaman Status Keanggotaan Jemaat (bisa diakses jemaat berstatus apapun)
Route::middleware('auth')->get('/jemaat/status', function () {
    return view('pages.jemaat.status');
})->name('jemaat.status');

// Layanan Self-Service Khusus Jemaat Aktif
Route::prefix('jemaat')->name('jemaat.')->middleware(['auth', 'role:Jemaat', 'jemaat.aktif'])->group(function () {
    // Pengajuan Sakramen
    Route::get('/sakramen', [JemaatSakramenController::class, 'index'])->name('sakramen.index');
    Route::get('/sakramen/create', [JemaatSakramenController::class, 'create'])->name('sakramen.create');
    Route::post('/sakramen', [JemaatSakramenController::class, 'store'])->name('sakramen.store');

    // Event Jemaat
    Route::get('/event', [JemaatEventController::class, 'index'])->name('event.index');
    Route::post('/event/{event}/daftar', [JemaatEventController::class, 'daftar'])->name('event.daftar');
    Route::post('/event/{event}/batal', [JemaatEventController::class, 'batal'])->name('event.batal');

    // Permohonan Doa
    Route::get('/permohonan-doa', [JemaatPermohonanDoaController::class, 'index'])->name('permohonan-doa.index');
    Route::get('/permohonan-doa/create', [JemaatPermohonanDoaController::class, 'create'])->name('permohonan-doa.create');
    Route::post('/permohonan-doa', [JemaatPermohonanDoaController::class, 'store'])->name('permohonan-doa.store');
});

// Panel Pengelolaan (Dilindungi sistem login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard — bisa diakses semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notification Routes — bisa diakses semua role
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Khusus Admin — User, Role & Inventaris Gereja
    Route::middleware('role:Admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show', 'create']);
        Route::resource('role', RoleController::class)->except(['show']);

        // Modul Inventaris
        Route::resource('kategori-inventaris', KategoriInventarisController::class)->except(['show', 'create', 'edit']);
        Route::resource('inventaris', InventarisController::class)->except(['show', 'create', 'edit']);
    });

    // Khusus Bendahara — Keuangan Kas Gereja
    Route::middleware('role:Bendahara')->group(function () {
        Route::resource('kategori-keuangan', KategoriKeuanganController::class)->except(['show', 'create', 'edit']);
        Route::resource('keuangan', KeuanganController::class)->except(['show', 'create', 'edit']);
        Route::get('laporan/keuangan', [KeuanganController::class, 'laporan'])->name('laporan.keuangan');
        Route::get('laporan/keuangan/pdf', [KeuanganController::class, 'exportPdf'])->name('laporan.keuangan.pdf');
    });

    // Khusus Sekretaris — Operasional, Sakramen, Event, & Permohonan Doa
    Route::middleware('role:Sekretaris')->group(function () {
        Route::resource('konten', KontenController::class)->except(['show']);
        Route::patch('konten/{konten}/status', [KontenController::class, 'updateStatus'])->name('konten.updateStatus');
        Route::resource('kategorial', KategorialController::class)->except(['show']);
        Route::resource('phmj', PhmjController::class)->except(['show']);
        Route::resource('phmj-jabatan', PhmjJabatanController::class)->except(['show']);
        Route::resource('kebaktian', KebaktianController::class)->except(['show']);

        // Sektor & Jemaat
        Route::resource('sektor', SektorController::class)->except(['show']);
        Route::resource('jemaat', JemaatController::class)->except(['show']);

        // Pengajuan Sakramen
        Route::get('pengajuan-sakramen', [PengajuanSakramenController::class, 'index'])->name('pengajuan-sakramen.index');
        Route::get('pengajuan-sakramen/{pengajuan_sakramen}', [PengajuanSakramenController::class, 'show'])->name('pengajuan-sakramen.show');
        Route::patch('pengajuan-sakramen/{pengajuan_sakramen}/verifikasi', [PengajuanSakramenController::class, 'verifikasi'])->name('pengajuan-sakramen.verifikasi');
        Route::get('laporan/sakramen', [PengajuanSakramenController::class, 'laporan'])->name('laporan.sakramen');
        Route::get('laporan/sakramen/pdf', [PengajuanSakramenController::class, 'exportPdf'])->name('laporan.sakramen.pdf');

        // Event Gereja
        Route::resource('event', EventController::class);
        Route::patch('event/{event}/status', [EventController::class, 'updateStatus'])->name('event.updateStatus');
        Route::get('event/{event}/peserta', [EventController::class, 'peserta'])->name('event.peserta');
        Route::patch('event/{event}/peserta/{pendaftaran}/kehadiran', [EventController::class, 'updateKehadiran'])->name('event.kehadiran');

        // Permohonan Doa
        Route::get('permohonan-doa', [PermohonanDoaController::class, 'index'])->name('permohonan-doa.index');
        Route::patch('permohonan-doa/{permohonan_doa}/status', [PermohonanDoaController::class, 'updateStatus'])->name('permohonan-doa.status');
        Route::patch('permohonan-doa/{permohonan_doa}/toggle-publik', [PermohonanDoaController::class, 'togglePublik'])->name('permohonan-doa.toggle-publik');
        Route::delete('permohonan-doa/{permohonan_doa}', [PermohonanDoaController::class, 'destroy'])->name('permohonan-doa.destroy');

        // Laporan Kebaktian
        Route::get('laporan/kebaktian', [LaporanKebaktianController::class, 'index'])->name('laporan.kebaktian');
        Route::get('laporan/kebaktian/pdf', [LaporanKebaktianController::class, 'exportPdf'])->name('laporan.kebaktian.pdf');
    });
});
