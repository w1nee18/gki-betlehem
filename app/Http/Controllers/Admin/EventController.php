<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use App\Models\Event;
use App\Models\PendaftaranEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $query = Event::with('user')
            ->withCount('pendaftaranEvent')
            ->orderBy('tanggal_mulai', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $events = $query->paginate(12)->withQueryString();

        return view('admin.event.index', compact('events', 'status'));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();
        $data['id_user'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event gereja berhasil dibuat.');
    }

    public function edit(Event $event)
    {
        return view('admin.event.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($event->foto && Storage::disk('public')->exists($event->foto)) {
                Storage::disk('public')->delete($event->foto);
            }
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.event.index')
            ->with('success', 'Data event gereja berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->foto && Storage::disk('public')->exists($event->foto)) {
            Storage::disk('public')->delete($event->foto);
        }

        $event->delete();

        return redirect()->route('admin.event.index')
            ->with('success', 'Event gereja berhasil dihapus.');
    }

    /**
     * Update status publikasi event (Draft / Publish / Selesai).
     */
    public function updateStatus(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|in:Draft,Publish,Selesai',
        ]);

        $event->update(['status' => $request->status]);

        return back()->with('success', "Status event '{$event->nama_event}' berhasil diubah menjadi {$request->status}.");
    }

    /**
     * Daftar peserta yang mendaftar pada event ini.
     */
    public function peserta(Event $event)
    {
        $peserta = $event->pendaftaranEvent()
            ->with('jemaat.sektor')
            ->orderBy('tanggal_daftar', 'asc')
            ->paginate(20);

        $totalHadir = $event->pendaftaranEvent()->where('status_kehadiran', 'Hadir')->count();
        $totalTidakHadir = $event->pendaftaranEvent()->where('status_kehadiran', 'Tidak Hadir')->count();
        $totalTerdaftar = $event->pendaftaranEvent()->where('status_kehadiran', 'Terdaftar')->count();

        return view('admin.event.peserta', compact(
            'event',
            'peserta',
            'totalHadir',
            'totalTidakHadir',
            'totalTerdaftar'
        ));
    }

    /**
     * Update status kehadiran peserta event.
     */
    public function updateKehadiran(Request $request, Event $event, PendaftaranEvent $pendaftaran)
    {
        $request->validate([
            'status_kehadiran' => 'required|in:Terdaftar,Hadir,Tidak Hadir',
        ]);

        $pendaftaran->update([
            'status_kehadiran' => $request->status_kehadiran,
        ]);

        return back()->with('success', 'Status kehadiran peserta berhasil diperbarui.');
    }
}
