<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PendaftaranEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Tampilkan katalog event gereja yang sedang dipublikasikan.
     */
    public function index()
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            return redirect()->route('jemaat.status');
        }

        $events = Event::with('user')
            ->withCount('pendaftaranEvent')
            ->where('status', 'Publish')
            ->orderBy('tanggal_mulai', 'asc')
            ->paginate(9);

        $registeredEventIds = PendaftaranEvent::where('id_jemaat', $jemaat->id)
            ->pluck('id_event')
            ->toArray();

        return view('pages.jemaat.event.index', compact('events', 'jemaat', 'registeredEventIds'));
    }

    /**
     * Pendaftaran mandiri jemaat ke sebuah event gereja.
     * Menggunakan DB::transaction dan row lock (lockForUpdate) untuk mencegah race condition kuota.
     */
    public function daftar(Request $request, Event $event)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403, 'Profil jemaat tidak ditemukan.');
        }

        if (PendaftaranEvent::where('id_event', $event->id)->where('id_jemaat', $jemaat->id)->exists()) {
            return back()->with('warning', 'Anda sudah terdaftar pada event ini.');
        }

        try {
            DB::transaction(function () use ($event, $jemaat) {
                $lockedEvent = Event::lockForUpdate()->find($event->id);

                if ($lockedEvent->status !== 'Publish') {
                    throw new \Exception('Event ini sudah tidak membuka pendaftaran.');
                }

                $terdaftar = $lockedEvent->pendaftaranEvent()->count();
                if ($lockedEvent->kuota !== null && $terdaftar >= $lockedEvent->kuota) {
                    throw new \Exception('Mohon maaf, kuota pendaftaran untuk event ini sudah penuh.');
                }

                PendaftaranEvent::create([
                    'id_event'         => $lockedEvent->id,
                    'id_jemaat'        => $jemaat->id,
                    'tanggal_daftar'   => now(),
                    'status_kehadiran' => 'Terdaftar',
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pendaftaran berhasil! Anda telah terdaftar pada kegiatan '{$event->nama_event}'.");
    }

    /**
     * Pembatalan pendaftaran event oleh jemaat sendiri.
     */
    public function batal(Request $request, Event $event)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        PendaftaranEvent::where('id_event', $event->id)
            ->where('id_jemaat', $jemaat->id)
            ->delete();

        return back()->with('success', "Pendaftaran Anda pada kegiatan '{$event->nama_event}' telah dibatalkan.");
    }
}
