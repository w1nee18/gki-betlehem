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
use App\Http\Controllers\Admin\SuratKeteranganController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\VerifikasiJemaatController;
use App\Http\Controllers\Jemaat\ProfilController as JemaatProfilController;
use App\Http\Controllers\Admin\RekomendasiController;
use App\Http\Controllers\Admin\DataMigrationController;

use App\Http\Controllers\Jemaat\SakramenController as JemaatSakramenController;
use App\Http\Controllers\Jemaat\SuratKeteranganController as JemaatSuratKeteranganController;
use App\Http\Controllers\Jemaat\KegiatanController as JemaatKegiatanController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication & Self Registration
Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware(\App\Http\Middleware\AuthSecurityShieldMiddleware::class)->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->middleware(\App\Http\Middleware\AuthSecurityShieldMiddleware::class)->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterJemaatController::class, 'showRegistrationForm'])->middleware(\App\Http\Middleware\AuthSecurityShieldMiddleware::class)->name('register');
// Route::post('/register', [RegisterJemaatController::class, 'register'])->middleware(\App\Http\Middleware\AuthSecurityShieldMiddleware::class)->name('register.post'); // Dinonaktifkan: /register hanya halaman informasi

// Verifikasi Email OTP Jemaat
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [RegisterJemaatController::class, 'showVerifyEmailForm'])->name('verification.notice');
    Route::post('/email/verify', [RegisterJemaatController::class, 'verifyEmailOtp'])->name('verification.verify');
    Route::post('/email/verify/resend', [RegisterJemaatController::class, 'resendEmailOtp'])->name('verification.resend');
});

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

    Route::get('/kegiatan', [InformationController::class, 'kegiatan'])->name('kegiatan');
});

// Downloads
Route::prefix('downloads')->name('downloads.')->group(function () {
    Route::get('/form', [DownloadController::class, 'form'])->name('form');
    Route::get('/news', [DownloadController::class, 'news'])->name('news');
    Route::get('/worship', [DownloadController::class, 'worship'])->name('worship');
});

// Halaman Status Keanggotaan Jemaat (bisa diakses jemaat setelah verifikasi email)
Route::middleware('auth')->get('/jemaat/status', function () {
    $user = \Illuminate\Support\Facades\Auth::user();
    if ($user && $user->role?->nama_role === 'Jemaat' && is_null($user->email_verified_at)) {
        return redirect()->route('verification.notice');
    }

    return view('pages.jemaat.status');
})->name('jemaat.status');

// Layanan Self-Service Khusus Jemaat Aktif
Route::prefix('jemaat')->name('jemaat.')->middleware(['auth', 'role:Jemaat', 'jemaat.aktif'])->group(function () {
    // Pengajuan Sakramen
    Route::get('/sakramen', [JemaatSakramenController::class, 'index'])->name('sakramen.index');
    Route::get('/sakramen/create', [JemaatSakramenController::class, 'create'])->name('sakramen.create');
    Route::post('/sakramen', [JemaatSakramenController::class, 'store'])->name('sakramen.store');
    Route::post('/sakramen/upload-berkas', [JemaatSakramenController::class, 'uploadBerkas'])->name('sakramen.upload-berkas');
    Route::get('/sakramen/{pengajuan_sakramen}/download', [JemaatSakramenController::class, 'downloadSertifikat'])->name('sakramen.download-sertifikat');
    Route::get('/sakramen/download-berkas', [JemaatSakramenController::class, 'downloadBerkas'])->name('sakramen.download-berkas');

    // Surat Keterangan & Atestasi
    Route::get('/surat-keterangan', [JemaatSuratKeteranganController::class, 'index'])->name('surat-keterangan.index');
    Route::get('/surat-keterangan/create', [JemaatSuratKeteranganController::class, 'create'])->name('surat-keterangan.create');
    Route::post('/surat-keterangan', [JemaatSuratKeteranganController::class, 'store'])->name('surat-keterangan.store');
    Route::get('/surat-keterangan/{surat_keterangan}/download', [JemaatSuratKeteranganController::class, 'download'])->name('surat-keterangan.download');

    // Pendaftaran Kegiatan
    Route::get('/kegiatan', [JemaatKegiatanController::class, 'index'])->name('kegiatan.index');
    Route::post('/kegiatan/{kegiatan}/daftar', [JemaatKegiatanController::class, 'daftar'])->name('kegiatan.daftar');
    Route::delete('/kegiatan/{kegiatan}/batal', [JemaatKegiatanController::class, 'batal'])->name('kegiatan.batal');

    // Profil & Ubah Password Jemaat
    Route::get('/profil', [JemaatProfilController::class, 'index'])->name('profil.index');
    Route::patch('/profil', [JemaatProfilController::class, 'updateProfil'])->name('profil.update');
    Route::patch('/profil/password', [JemaatProfilController::class, 'updatePassword'])->name('profil.password');
});

// Panel Pengelolaan (Dilindungi sistem login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard — bisa diakses semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notification Routes — bisa diakses semua role
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');
    Route::get('/notifications/{id}/visit', [NotificationController::class, 'visit'])->name('notifications.visit');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Khusus Admin — User & Role
    Route::middleware('role:Admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show', 'create']);
        Route::resource('role', RoleController::class)->except(['show']);
    });

    // Khusus Bendahara — Keuangan Kas Gereja
    Route::middleware('role:Bendahara')->group(function () {
        Route::resource('kategori-keuangan', KategoriKeuanganController::class)->except(['show', 'create', 'edit']);
        Route::resource('keuangan', KeuanganController::class)->except(['show', 'create', 'edit']);
        Route::get('laporan/keuangan', [KeuanganController::class, 'laporan'])->name('laporan.keuangan');
        Route::get('laporan/keuangan/pdf', [KeuanganController::class, 'exportPdf'])->name('laporan.keuangan.pdf');
    });

    // Khusus Sekretaris — Operasional, Sakramen, & Layanan Jemaat
    Route::middleware('role:Sekretaris')->group(function () {
        Route::resource('konten', KontenController::class)->except(['show']);
        Route::patch('konten/{konten}/status', [KontenController::class, 'updateStatus'])->name('konten.updateStatus');
        Route::resource('kategorial', KategorialController::class)->except(['show']);
        Route::resource('phmj', PhmjController::class)->except(['show']);
        Route::resource('phmj-jabatan', PhmjJabatanController::class)->except(['show']);
        Route::resource('kebaktian', KebaktianController::class)->except(['show']);
        Route::patch('kebaktian/{kebaktian}/status', [KebaktianController::class, 'updateStatus'])->name('kebaktian.updateStatus');

        // Sektor & Jemaat
        Route::resource('sektor', SektorController::class)->except(['show']);
        Route::resource('jemaat', JemaatController::class)->except(['show']);

        // Inventaris Gereja
        Route::resource('kategori-inventaris', KategoriInventarisController::class)->except(['show', 'create', 'edit']);
        Route::resource('inventaris', InventarisController::class)->except(['show', 'create', 'edit']);
        Route::get('pengajuan-sakramen', [PengajuanSakramenController::class, 'index'])->name('pengajuan-sakramen.index');
        Route::get('pengajuan-sakramen/{pengajuan_sakramen}', [PengajuanSakramenController::class, 'show'])->name('pengajuan-sakramen.show');
        Route::patch('pengajuan-sakramen/{pengajuan_sakramen}/verifikasi', [PengajuanSakramenController::class, 'verifikasi'])->name('pengajuan-sakramen.verifikasi');
        Route::get('pengajuan-sakramen/{pengajuan_sakramen}/download', [PengajuanSakramenController::class, 'downloadSertifikat'])->name('pengajuan-sakramen.download');
        Route::get('laporan/sakramen', [PengajuanSakramenController::class, 'laporan'])->name('laporan.sakramen');
        Route::get('laporan/sakramen/pdf', [PengajuanSakramenController::class, 'exportPdf'])->name('laporan.sakramen.pdf');


        // Surat Keterangan & Atestasi (Admin)
        Route::get('surat-keterangan', [SuratKeteranganController::class, 'index'])->name('surat-keterangan.index');
        Route::get('surat-keterangan/{surat_keterangan}', [SuratKeteranganController::class, 'show'])->name('surat-keterangan.show');
        Route::patch('surat-keterangan/{surat_keterangan}/verifikasi', [SuratKeteranganController::class, 'verifikasi'])->name('surat-keterangan.verifikasi');
        Route::get('surat-keterangan/{surat_keterangan}/download', [SuratKeteranganController::class, 'download'])->name('surat-keterangan.download');
        Route::delete('surat-keterangan/{surat_keterangan}', [SuratKeteranganController::class, 'destroy'])->name('surat-keterangan.destroy');

        // Kegiatan Gereja (Admin CRUD)
        Route::resource('kegiatan', KegiatanController::class);

        // Verifikasi Keanggotaan Jemaat Baru
        Route::get('verifikasi-jemaat', [VerifikasiJemaatController::class, 'index'])->name('verifikasi-jemaat.index');
        Route::get('verifikasi-jemaat/{jemaat}', [VerifikasiJemaatController::class, 'show'])->name('verifikasi-jemaat.show');
        Route::post('verifikasi-jemaat', [VerifikasiJemaatController::class, 'store'])->name('verifikasi-jemaat.store');
        Route::patch('verifikasi-jemaat/{jemaat}/verifikasi', [VerifikasiJemaatController::class, 'verifikasi'])->name('verifikasi-jemaat.verifikasi');
        Route::patch('verifikasi-jemaat/{jemaat}/reset-password', [VerifikasiJemaatController::class, 'resetPassword'])->name('verifikasi-jemaat.reset-password');

        // Rekomendasi Sakramen (Baptis & Sidi)
        Route::get('rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi.index');
        Route::patch('rekomendasi/{jemaat}/tindak-lanjuti', [RekomendasiController::class, 'tindakLanjuti'])->name('rekomendasi.tindak-lanjuti');
        Route::get('rekomendasi/undangan/{jemaat}/pdf', [RekomendasiController::class, 'undanganPdf'])->name('rekomendasi.undangan-pdf');

        // Migrasi Data Excel
        Route::get('migrasi-data', [DataMigrationController::class, 'index'])->name('migrasi.index');
        Route::get('migrasi-data/{modul}/template', [DataMigrationController::class, 'downloadTemplate'])->name('migrasi.template');
        Route::post('migrasi-data/{modul}/upload', [DataMigrationController::class, 'upload'])->middleware('throttle:migrasi-upload')->name('migrasi.upload');
        Route::get('migrasi-data/log/{migrationLog}/error', [DataMigrationController::class, 'downloadError'])->name('migrasi.download-error');
        Route::get('migrasi-data/log/{migrationLog}/source', [DataMigrationController::class, 'downloadSource'])->name('migrasi.download-source');

        // Laporan Kebaktian
        Route::get('laporan/kebaktian', [LaporanKebaktianController::class, 'index'])->name('laporan.kebaktian');
        Route::get('laporan/kebaktian/pdf', [LaporanKebaktianController::class, 'exportPdf'])->name('laporan.kebaktian.pdf');
    });
});
