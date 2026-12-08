<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MigrationLog;
use App\Models\SecurityAuditLog;
use App\Notifications\AdminNotification;
use App\Services\DataMigrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DataMigrationController extends Controller
{
    public function __construct(private DataMigrationService $migrationService)
    {
    }

    public function index()
    {
        $modules = $this->migrationService->getModules();
        $logsByModule = MigrationLog::with('user')
            ->latest()
            ->take(100)
            ->get()
            ->groupBy('modul');

        return view('admin.migrasi.index', compact('modules', 'logsByModule'));
    }

    public function downloadTemplate(Request $request, string $modul)
    {
        $modules = $this->migrationService->getModules();
        $mod = $modules[$modul] ?? abort(404);
        $withData = $request->boolean('with_data');

        $spreadsheet = $this->migrationService->buildTemplateSpreadsheet($modul, $withData);
        $suffix = $withData ? 'dengan-data' : 'kosong';
        $filename = "Template-Migrasi-{$modul}-{$suffix}-" . now()->format('Ymd') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function upload(Request $request, string $modul)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls|max:10240',
            'mode'       => 'nullable|in:insert,upsert',
        ], [
            'file_excel.required' => 'Silakan pilih file Excel (.xlsx) terlebih dahulu.',
            'file_excel.mimes'    => 'Format file harus berupa Excel (.xlsx atau .xls).',
            'file_excel.max'      => 'Ukuran file maksimal 10 MB.',
        ]);

        $mode = $request->input('mode', 'insert');
        $result = $this->migrationService->processUpload($modul, $request->file('file_excel'), $mode);

        if (!$result['ok']) {
            return response()->json([
                'ok'      => false,
                'message' => $result['message'],
            ], 422);
        }

        SecurityAuditLog::record('data_migration_executed', 'info', ['modul' => $result['modul'], 'sukses' => $result['jumlah_sukses'], 'gagal' => $result['jumlah_gagal']]);

        $log = MigrationLog::create([
            'id_user'       => Auth::id(),
            'modul'         => $result['modul'],
            'nama_modul'    => $result['nama_modul'],
            'mode'          => $result['mode'],
            'nama_file'     => $result['nama_file'],
            'file_sumber'   => $result['file_sumber'],
            'file_error'    => $result['file_error'],
            'total_baris'   => $result['total_baris'],
            'jumlah_sukses' => $result['jumlah_sukses'],
            'jumlah_gagal'  => $result['jumlah_gagal'],
            'status'        => $result['status'],
        ]);

        Auth::user()->notify(new AdminNotification(
            title:   'Migrasi ' . $result['nama_modul'],
            message: "Proses migrasi {$result['nama_file']} selesai: {$result['jumlah_sukses']} sukses, {$result['jumlah_gagal']} gagal.",
            icon:    '📥',
            url:     route('admin.migrasi.index'),
        ));

        return response()->json([
            'ok'            => true,
            'log_id'        => $log->id,
            'nama_modul'    => $result['nama_modul'],
            'nama_file'     => $result['nama_file'],
            'total_baris'   => $result['total_baris'],
            'jumlah_sukses' => $result['jumlah_sukses'],
            'jumlah_gagal'  => $result['jumlah_gagal'],
            'status'        => $result['status'],
            'error_preview' => $result['error_preview'],
            'error_url'     => $result['file_error'] ? route('admin.migrasi.download-error', $log->id) : null,
            'source_url'    => $result['file_sumber'] ? route('admin.migrasi.download-source', $log->id) : null,
            'created_at'    => $log->created_at->translatedFormat('d F Y H:i:s'),
            'user_name'     => Auth::user()->nama,
            'mode_label'    => $mode === 'upsert' ? 'Update / Insert' : 'Insert',
        ]);
    }

    public function downloadError(MigrationLog $migrationLog)
    {
        if (!$migrationLog->file_error || !Storage::disk('local')->exists($migrationLog->file_error)) {
            return back()->with('error', 'File data gagal tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $migrationLog->file_error,
            'Data-Gagal-' . $migrationLog->modul . '-' . $migrationLog->id . '.xlsx'
        );
    }

    public function downloadSource(MigrationLog $migrationLog)
    {
        if (!$migrationLog->file_sumber || !Storage::disk('local')->exists($migrationLog->file_sumber)) {
            return back()->with('error', 'File arsip migrasi tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $migrationLog->file_sumber,
            $migrationLog->nama_file
        );
    }
}
