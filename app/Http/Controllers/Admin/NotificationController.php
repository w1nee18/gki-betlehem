<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jemaat;
use App\Models\PengajuanSakramen;
use App\Models\SuratKeterangan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Endpoint JSON untuk pembaruan notifikasi real-time tanpa refresh.
     */
    public function poll()
    {
        $user = Auth::user();
        $userRole = $user->role->nama_role ?? '';
        $unreadCount = $user->unreadNotifications()->count();
        $notifications = $user->notifications()->latest()->take(5)->get();

        $rekomendasiItems = [];

        if ($userRole === 'Jemaat' && $user->jemaat) {
            $jemaat = $user->jemaat;
            $umur = $jemaat->tanggal_lahir ? Carbon::parse($jemaat->tanggal_lahir)->age : null;

            $adaPengajuanBaptis = PengajuanSakramen::where('id_jemaat', $jemaat->id)
                ->where('jenis_sakramen', 'Baptis')
                ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui'])
                ->exists();

            $adaPengajuanSidi = PengajuanSakramen::where('id_jemaat', $jemaat->id)
                ->where('jenis_sakramen', 'Sidi')
                ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui'])
                ->exists();

            if (!$jemaat->status_baptis && !$adaPengajuanBaptis) {
                $ketUmur = $umur !== null ? " (usia Anda saat ini {$umur} tahun)" : "";
                $rekomendasiItems[] = [
                    'type'    => 'baptis',
                    'title'   => 'Rekomendasi Sakramen Baptis',
                    'message' => "Anda belum terdaftar menerima Sakramen Baptis Kudus{$ketUmur}. Silakan ajukan pelayanan Baptis.",
                    'url'     => route('jemaat.sakramen.create', ['jenis' => 'Baptis']),
                    'count'   => 1,
                ];
            }

            if (!$jemaat->status_sidi && !$adaPengajuanSidi && ($umur === null || $umur >= 17)) {
                $ketSidi = !$jemaat->status_baptis
                    ? "Anda sudah memasuki usia Peneguhan Sidi ({$umur} tahun). Harap menyelesaikan Baptis Kudus terlebih dahulu sebelum Sidi."
                    : "Usia Anda ({$umur} tahun) telah memenuhi syarat Peneguhan Sidi. Silakan ajukan pelayanan Sidi.";
                $rekomendasiItems[] = [
                    'type'    => 'sidi',
                    'title'   => 'Rekomendasi Peneguhan Sidi',
                    'message' => $ketSidi,
                    'url'     => route('jemaat.sakramen.create', ['jenis' => $jemaat->status_baptis ? 'Sidi' : 'Baptis']),
                    'count'   => 1,
                ];
            }
        }

        if ($userRole === 'Sekretaris') {
            $totalBaptis = Jemaat::where('status_keanggotaan', 'Aktif')
                ->where('status_baptis', false)
                ->whereNull('tindak_lanjut_baptis')
                ->whereDoesntHave('pengajuanSakramen', fn ($q) => $q->where('jenis_sakramen', 'Baptis')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
                ->count();

            $totalSidi = Jemaat::where('status_keanggotaan', 'Aktif')
                ->where('status_baptis', true)
                ->where('status_sidi', false)
                ->whereNotNull('tanggal_lahir')
                ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(17)->toDateString())
                ->whereNull('tindak_lanjut_sidi')
                ->whereDoesntHave('pengajuanSakramen', fn ($q) => $q->where('jenis_sakramen', 'Sidi')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
                ->count();

            $totalVerifikasi = Jemaat::whereNotNull('id_user')
                ->where(function ($q) {
                    $q->where('status_akun', 'Menunggu Verifikasi')
                        ->orWhere(function ($sub) {
                            $sub->whereNull('status_akun')->where('status_keanggotaan', 'Menunggu Verifikasi');
                        });
                })->count();

            $totalSuratMenunggu = SuratKeterangan::where('status', 'Menunggu')->count();
            $totalSakramenMenunggu = PengajuanSakramen::where('status', 'Menunggu Verifikasi')->count();

            if ($totalVerifikasi > 0) {
                $rekomendasiItems[] = [
                    'type'    => 'verifikasi',
                    'title'   => 'Verifikasi Akun Jemaat',
                    'message' => "{$totalVerifikasi} pendaftaran akun mandiri menunggu verifikasi.",
                    'url'     => route('admin.verifikasi-jemaat.index'),
                    'count'   => $totalVerifikasi,
                ];
            }

            if ($totalSuratMenunggu > 0) {
                $rekomendasiItems[] = [
                    'type'    => 'surat',
                    'title'   => 'Pengajuan Surat',
                    'message' => "{$totalSuratMenunggu} permohonan surat belum selesai diproses.",
                    'url'     => route('admin.surat-keterangan.index'),
                    'count'   => $totalSuratMenunggu,
                ];
            }

            if ($totalSakramenMenunggu > 0) {
                $rekomendasiItems[] = [
                    'type'    => 'sakramen',
                    'title'   => 'Pengajuan Sakramen',
                    'message' => "{$totalSakramenMenunggu} pengajuan sakramen menunggu verifikasi.",
                    'url'     => route('admin.pengajuan-sakramen.index'),
                    'count'   => $totalSakramenMenunggu,
                ];
            }

            if ($totalBaptis > 0) {
                $rekomendasiItems[] = [
                    'type'    => 'baptis',
                    'title'   => 'Rekomendasi Baptis',
                    'message' => "{$totalBaptis} jemaat aktif belum menerima Baptis Kudus.",
                    'url'     => route('admin.rekomendasi.index', ['tab' => 'baptis']),
                    'count'   => $totalBaptis,
                ];
            }

            if ($totalSidi > 0) {
                $rekomendasiItems[] = [
                    'type'    => 'sidi',
                    'title'   => 'Rekomendasi Sidi',
                    'message' => "{$totalSidi} jemaat (usia ≥17 tahun) belum mengikuti Sidi.",
                    'url'     => route('admin.rekomendasi.index', ['tab' => 'sidi']),
                    'count'   => $totalSidi,
                ];
            }
        }

        $totalRekomendasiAktif = count($rekomendasiItems);
        $bellBadge = $unreadCount + $totalRekomendasiAktif;
        $latestUnread = $user->unreadNotifications()->latest()->first();

        $html = view('components.notification-dropdown-content', compact(
            'unreadCount',
            'notifications',
            'rekomendasiItems',
            'totalRekomendasiAktif',
            'bellBadge'
        ))->render();

        return response()->json([
            'bellBadge'   => $bellBadge,
            'unreadCount' => $unreadCount,
            'latestId'    => $latestUnread?->id,
            'latestTitle' => $latestUnread?->data['title'] ?? null,
            'latestMsg'   => $latestUnread?->data['message'] ?? null,
            'latestUrl'   => $latestUnread ? route('admin.notifications.visit', $latestUnread->id) : null,
            'html'        => $html,
        ]);
    }

    /**
     * Buka notifikasi sekaligus menandainya sebagai sudah dibaca.
     */
    public function visit(string $id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $fallback = ($user->role?->nama_role === 'Jemaat')
            ? route('jemaat.status')
            : route('admin.dashboard');

        $targetUrl = $notification->data['url'] ?? $fallback;

        return redirect($targetUrl);
    }

    /**
     * Tandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(string $id)
    {
        $notification = Auth::user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
