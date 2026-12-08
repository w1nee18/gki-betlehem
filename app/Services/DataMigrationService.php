<?php

namespace App\Services;

use App\Models\Inventaris;
use App\Models\Jemaat;
use App\Models\KategoriInventaris;
use App\Models\Kategorial;
use App\Models\Phmj;
use App\Models\PhmjJabatan;
use App\Models\Sektor;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DataMigrationService
{
    public function getModules(): array
    {
        return [
            'sektor' => [
                'key'         => 'sektor',
                'group'       => 'Master Wilayah & Jemaat',
                'title'       => 'Data Sektor',
                'subtitle'    => 'Migrasi master wilayah sektor pelayanan jemaat',
                'icon'        => 'map-pin',
                'unique_key'  => 'nama_wilayah',
                'headers'     => ['nama_wilayah', 'kategori_wilayah', 'deskripsi'],
                'labels'      => ['Nama Wilayah (Wajib)', 'Kategori Wilayah', 'Deskripsi'],
                'rules'       => [
                    ['nama_wilayah', 'Wajib, Unik', 'Teks (maks 100 karakter)', 'Nama wilayah sektor pelayanan, misal: Galilea, Kalvari, Betania', 'Galilea'],
                    ['kategori_wilayah', 'Opsional', 'Teks', 'Kategori atau rayon wilayah pelayanan', 'Rayon I'],
                    ['deskripsi', 'Opsional', 'Teks', 'Keterangan tambahan batas wilayah sektor', 'Wilayah Dok II Atas'],
                ],
            ],
            'jemaat' => [
                'key'         => 'jemaat',
                'group'       => 'Master Wilayah & Jemaat',
                'title'       => 'Data Jemaat',
                'subtitle'    => 'Migrasi data induk jemaat, NIK, sektor, serta status baptis & sidi',
                'icon'        => 'users',
                'unique_key'  => 'nik',
                'headers'     => [
                    'nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
                    'alamat', 'no_tlp', 'email', 'nama_sektor', 'status_perkawinan',
                    'status_keanggotaan', 'tanggal_bergabung', 'status_baptis',
                    'tanggal_baptis', 'status_sidi', 'tanggal_sidi', 'pekerjaan', 'pendidikan_terakhir'
                ],
                'labels'      => [
                    'NIK (Wajib 16 Digit)', 'Nama Lengkap (Wajib)', 'Jenis Kelamin (L/P)', 'Tempat Lahir', 'Tanggal Lahir (YYYY-MM-DD)',
                    'Alamat', 'No. Telepon/HP', 'Email', 'Nama Sektor', 'Status Perkawinan',
                    'Status Keanggotaan', 'Tanggal Bergabung', 'Status Baptis (Ya/Tidak)',
                    'Tanggal Baptis', 'Status Sidi (Ya/Tidak)', 'Tanggal Sidi', 'Pekerjaan', 'Pendidikan Terakhir'
                ],
                'rules'       => [
                    ['nik', 'Wajib, Unik', '16 digit angka', 'Nomor Induk Kependudukan (16 digit)', '9171012508950001'],
                    ['nama', 'Wajib', 'Teks', 'Nama lengkap sesuai KTP/Akta', 'Yohanes Wamafma'],
                    ['jenis_kelamin', 'Wajib', 'L atau P', 'L = Laki-laki, P = Perempuan', 'L'],
                    ['tempat_lahir', 'Opsional', 'Teks', 'Kota/Kabupaten kelahiran', 'Jayapura'],
                    ['tanggal_lahir', 'Opsional', 'YYYY-MM-DD', 'Format tanggal tahun-bulan-hari', '1995-08-25'],
                    ['alamat', 'Opsional', 'Teks', 'Alamat domisili saat ini', 'Jl. Sam Ratulangi Dok II'],
                    ['no_tlp', 'Opsional', 'Angka/Teks', 'Nomor WhatsApp/HP aktif', '081248001122'],
                    ['email', 'Opsional', 'Email valid', 'Alamat email aktif jemaat', 'yohanes@example.com'],
                    ['nama_sektor', 'Opsional', 'Sesuai Data Sektor', 'Harus sama dengan nama_wilayah di menu Data Sektor', 'Galilea'],
                    ['status_perkawinan', 'Opsional', 'Pilihan baku', 'Belum Menikah / Menikah / Cerai / Janda / Duda', 'Menikah'],
                    ['status_keanggotaan', 'Opsional', 'Pilihan baku (Default: Aktif)', 'Aktif / Tidak Aktif / Pindah / Meninggal', 'Aktif'],
                    ['tanggal_bergabung', 'Opsional', 'YYYY-MM-DD', 'Tanggal terdaftar sebagai warga jemaat', '2020-01-12'],
                    ['status_baptis', 'Opsional', 'Ya atau Tidak', 'Isi Ya jika sudah dibaptis, Tidak jika belum', 'Ya'],
                    ['tanggal_baptis', 'Opsional', 'YYYY-MM-DD', 'Tanggal pelaksanaan Baptis Kudus', '1996-04-14'],
                    ['status_sidi', 'Opsional', 'Ya atau Tidak', 'Isi Ya jika sudah Sidi, Tidak jika belum', 'Ya'],
                    ['tanggal_sidi', 'Opsional', 'YYYY-MM-DD', 'Tanggal peneguhan Sidi', '2012-05-20'],
                    ['pekerjaan', 'Opsional', 'Teks', 'Pekerjaan utama jemaat', 'ASN / Pegawai Negeri'],
                    ['pendidikan_terakhir', 'Opsional', 'Teks', 'Jenjang pendidikan terakhir', 'S1'],
                ],
            ],
            'kategori_inventaris' => [
                'key'         => 'kategori_inventaris',
                'group'       => 'Aset & Inventaris Gereja',
                'title'       => 'Kategori Inventaris',
                'subtitle'    => 'Migrasi master kelompok barang dan aset gereja',
                'icon'        => 'boxes',
                'unique_key'  => 'nama_kategori',
                'headers'     => ['nama_kategori', 'deskripsi'],
                'labels'      => ['Nama Kategori (Wajib)', 'Deskripsi'],
                'rules'       => [
                    ['nama_kategori', 'Wajib, Unik', 'Teks', 'Nama kelompok barang inventaris', 'Elektronik & Multimedia'],
                    ['deskripsi', 'Opsional', 'Teks', 'Keterangan jenis barang dalam kategori ini', 'Perangkat audio, proyektor, dan komputer gereja'],
                ],
            ],
            'inventaris' => [
                'key'         => 'inventaris',
                'group'       => 'Aset & Inventaris Gereja',
                'title'       => 'Data Inventaris',
                'subtitle'    => 'Migrasi daftar aset, jumlah, kondisi, dan lokasi penyimpanan',
                'icon'        => 'package',
                'unique_key'  => 'nama_barang|lokasi',
                'headers'     => ['nama_barang', 'nama_kategori', 'jumlah', 'kondisi', 'lokasi', 'tanggal_perolehan', 'keterangan'],
                'labels'      => ['Nama Barang (Wajib)', 'Nama Kategori (Wajib)', 'Jumlah (Wajib)', 'Kondisi (Wajib)', 'Lokasi', 'Tanggal Perolehan', 'Keterangan'],
                'rules'       => [
                    ['nama_barang', 'Wajib (Unik per Lokasi)', 'Teks', 'Nama aset/barang inventaris', 'Mixer Audio Yamaha MG16XU'],
                    ['nama_kategori', 'Wajib', 'Sesuai Kategori Inventaris', 'Harus terdaftar pada master Kategori Inventaris', 'Elektronik & Multimedia'],
                    ['jumlah', 'Wajib', 'Angka bulat >= 1', 'Jumlah unit barang', '2'],
                    ['kondisi', 'Wajib', 'Pilihan baku', 'Baik / Rusak Ringan / Rusak Berat', 'Baik'],
                    ['lokasi', 'Opsional', 'Teks', 'Ruang atau gedung penyimpanan', 'Ruang Multimedia Gedung Gereja'],
                    ['tanggal_perolehan', 'Opsional', 'YYYY-MM-DD', 'Tanggal pembelian atau hibah diterima', '2024-06-15'],
                    ['keterangan', 'Opsional', 'Teks', 'Nomor seri, merk, atau catatan kondisi', 'Hibah Majelis Jemaat'],
                ],
            ],
            'phmj' => [
                'key'         => 'phmj',
                'group'       => 'Kepengurusan & Kategorial',
                'title'       => 'Jabatan & Data PHMJ',
                'subtitle'    => 'Migrasi struktur Pelaksana Harian Majelis Jemaat (otomatis buat jabatan jika belum ada)',
                'icon'        => 'briefcase',
                'unique_key'  => 'nama|nama_jabatan|periode_mulai',
                'headers'     => ['nama_jabatan', 'nik_jemaat', 'nama', 'periode_mulai', 'periode_selesai', 'status', 'deskripsi'],
                'labels'      => ['Nama Jabatan (Wajib)', 'NIK Jemaat (Opsional)', 'Nama Pengurus (Wajib)', 'Periode Mulai (Wajib)', 'Periode Selesai', 'Status (Aktif/Non-Aktif)', 'Deskripsi'],
                'rules'       => [
                    ['nama_jabatan', 'Wajib', 'Teks', 'Otomatis ditambahkan ke master Jabatan PHMJ jika belum ada', 'Ketua Majelis Jemaat'],
                    ['nik_jemaat', 'Opsional', '16 digit NIK', 'Jika diisi, otomatis ditautkan ke data induk jemaat', '9171012508950001'],
                    ['nama', 'Wajib', 'Teks', 'Nama lengkap pengurus PHMJ beserta gelar', 'Pdt. S. Tarigan, S.Th'],
                    ['periode_mulai', 'Wajib', 'YYYY-MM-DD', 'Tanggal mulai masa bakti', '2025-01-01'],
                    ['periode_selesai', 'Opsional', 'YYYY-MM-DD', 'Tanggal akhir masa bakti', '2030-01-01'],
                    ['status', 'Opsional', 'Aktif / Non-Aktif', 'Default: Aktif', 'Aktif'],
                    ['deskripsi', 'Opsional', 'Teks', 'Catatan bidang pelayanan', 'Koordinator Umum Pelayanan'],
                ],
            ],
            'kategorial' => [
                'key'         => 'kategorial',
                'group'       => 'Kepengurusan & Kategorial',
                'title'       => 'Data Kategorial',
                'subtitle'    => 'Migrasi unsur pelayanan kategorial gereja (PKB, PW, PAM, PAR)',
                'icon'        => 'layers',
                'unique_key'  => 'nama_kategorial',
                'headers'     => ['nama_kategorial', 'deskripsi'],
                'labels'      => ['Nama Kategorial (Wajib)', 'Deskripsi'],
                'rules'       => [
                    ['nama_kategorial', 'Wajib, Unik', 'Teks', 'Nama unsur pelayanan kategorial', 'Persekutuan Pemuda (PAM)'],
                    ['deskripsi', 'Opsional', 'Teks', 'Keterangan jadwal atau ruang lingkup kategorial', 'Pelayanan pemuda usia 17-35 tahun'],
                ],
            ],
        ];
    }

    public function buildTemplateSpreadsheet(string $moduleKey, bool $withData = false): Spreadsheet
    {
        $modules = $this->getModules();
        $mod = $modules[$moduleKey] ?? abort(404);

        $spreadsheet = new Spreadsheet();

        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Data_Migrasi');

        $headers = $mod['headers'];
        foreach ($headers as $colIdx => $headerName) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet1->setCellValue($colLetter . '1', $headerName);
            $sheet1->getStyle($colLetter . '1')->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '14305A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            ]);
            $sheet1->getColumnDimension($colLetter)->setAutoSize(true);
        }
        $sheet1->getRowDimension(1)->setRowHeight(26);

        if ($withData) {
            $rows = $this->exportExistingRows($moduleKey);
            $rowNum = 2;
            foreach ($rows as $rowData) {
                foreach ($headers as $colIdx => $key) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
                    $val = $rowData[$key] ?? '';
                    $sheet1->setCellValueExplicit($colLetter . $rowNum, (string) $val, DataType::TYPE_STRING);
                }
                $rowNum++;
            }
        }

        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Panduan_&_Contoh');

        $sheet2->setCellValue('A1', 'PANDUAN PENGISIAN MIGRASI: ' . strtoupper($mod['title']));
        $sheet2->mergeCells('A1:E1');
        $sheet2->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '14305A']],
        ]);

        $sheet2->setCellValue('A2', 'Catatan: Isi data hanya pada Sheet 1 (Data_Migrasi) mulai baris ke-2. Jangan mengubah nama header kolom pada baris ke-1.');
        $sheet2->mergeCells('A2:E2');
        $sheet2->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '7C5832']],
        ]);

        $guideHeaders = ['Nama Kolom (Sheet 1)', 'Status', 'Format / Aturan', 'Keterangan Pengisian', 'Contoh Nilai'];
        foreach ($guideHeaders as $idx => $gh) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet2->setCellValue($col . '4', $gh);
            $sheet2->getStyle($col . '4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7C5832']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            ]);
        }

        $r = 5;
        foreach ($mod['rules'] as $rule) {
            foreach ($rule as $cIdx => $val) {
                $col = Coordinate::stringFromColumnIndex($cIdx + 1);
                $sheet2->setCellValueExplicit($col . $r, (string) $val, DataType::TYPE_STRING);
                $sheet2->getStyle($col . $r)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                ]);
            }
            $r++;
        }

        $r += 2;
        if ($moduleKey === 'jemaat') {
            $sektors = Sektor::pluck('nama_wilayah')->toArray();
            $sheet2->setCellValue('A' . $r, 'DAFTAR NAMA SEKTOR TERDAFTAR DI SISTEM:');
            $sheet2->getStyle('A' . $r)->getFont()->setBold(true);
            $sheet2->setCellValue('B' . $r, count($sektors) ? implode(', ', $sektors) : '(Belum ada data sektor)');
        } elseif ($moduleKey === 'inventaris') {
            $kats = KategoriInventaris::pluck('nama_kategori')->toArray();
            $sheet2->setCellValue('A' . $r, 'DAFTAR KATEGORI INVENTARIS TERDAFTAR:');
            $sheet2->getStyle('A' . $r)->getFont()->setBold(true);
            $sheet2->setCellValue('B' . $r, count($kats) ? implode(', ', $kats) : '(Belum ada kategori inventaris)');
        } elseif ($moduleKey === 'phmj') {
            $jabs = PhmjJabatan::pluck('nama_jabatan')->toArray();
            $sheet2->setCellValue('A' . $r, 'DAFTAR JABATAN PHMJ SAAT INI:');
            $sheet2->getStyle('A' . $r)->getFont()->setBold(true);
            $sheet2->setCellValue('B' . $r, count($jabs) ? implode(', ', $jabs) : '(Akan dibuat otomatis dari kolom nama_jabatan)');
        }

        foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
            $sheet2->getColumnDimension($col)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private function exportExistingRows(string $moduleKey): array
    {
        return match ($moduleKey) {
            'sektor' => Sektor::orderBy('nama_wilayah')->get()->map(fn ($s) => [
                'nama_wilayah'     => $s->nama_wilayah,
                'kategori_wilayah' => $s->kategori_wilayah,
                'deskripsi'        => $s->deskripsi,
            ])->toArray(),

            'jemaat' => Jemaat::with('sektor')->orderBy('nama')->get()->map(fn ($j) => [
                'nik'                 => $j->nik,
                'nama'                => $j->nama,
                'jenis_kelamin'       => $j->jenis_kelamin,
                'tempat_lahir'        => $j->tempat_lahir,
                'tanggal_lahir'       => $j->tanggal_lahir ? Carbon::parse($j->tanggal_lahir)->format('Y-m-d') : '',
                'alamat'              => $j->alamat,
                'no_tlp'              => $j->no_tlp,
                'email'               => $j->email,
                'nama_sektor'         => $j->sektor?->nama_wilayah ?? '',
                'status_perkawinan'   => $j->status_perkawinan,
                'status_keanggotaan'  => $j->status_keanggotaan,
                'tanggal_bergabung'   => $j->tanggal_bergabung ? Carbon::parse($j->tanggal_bergabung)->format('Y-m-d') : '',
                'status_baptis'       => $j->status_baptis ? 'Ya' : 'Tidak',
                'tanggal_baptis'      => $j->tanggal_baptis ? Carbon::parse($j->tanggal_baptis)->format('Y-m-d') : '',
                'status_sidi'         => $j->status_sidi ? 'Ya' : 'Tidak',
                'tanggal_sidi'        => $j->tanggal_sidi ? Carbon::parse($j->tanggal_sidi)->format('Y-m-d') : '',
                'pekerjaan'           => $j->pekerjaan,
                'pendidikan_terakhir' => $j->pendidikan_terakhir,
            ])->toArray(),

            'kategori_inventaris' => KategoriInventaris::orderBy('nama_kategori')->get()->map(fn ($k) => [
                'nama_kategori' => $k->nama_kategori,
                'deskripsi'     => $k->deskripsi,
            ])->toArray(),

            'inventaris' => Inventaris::with('kategoriInventaris')->orderBy('nama_barang')->get()->map(fn ($i) => [
                'nama_barang'       => $i->nama_barang,
                'nama_kategori'     => $i->kategoriInventaris?->nama_kategori ?? '',
                'jumlah'            => $i->jumlah,
                'kondisi'           => $i->kondisi,
                'lokasi'            => $i->lokasi,
                'tanggal_perolehan' => $i->tanggal_perolehan ? Carbon::parse($i->tanggal_perolehan)->format('Y-m-d') : '',
                'keterangan'        => $i->keterangan,
            ])->toArray(),

            'phmj' => Phmj::with(['jabatan', 'jemaat'])->orderBy('id')->get()->map(fn ($p) => [
                'nama_jabatan'    => $p->jabatan?->nama_jabatan ?? '',
                'nik_jemaat'      => $p->jemaat?->nik ?? '',
                'nama'            => $p->nama,
                'periode_mulai'   => $p->periode_mulai ? Carbon::parse($p->periode_mulai)->format('Y-m-d') : '',
                'periode_selesai' => $p->periode_selesai ? Carbon::parse($p->periode_selesai)->format('Y-m-d') : '',
                'status'          => $p->status ?? 'Aktif',
                'deskripsi'       => $p->deskripsi,
            ])->toArray(),

            'kategorial' => Kategorial::orderBy('nama_kategorial')->get()->map(fn ($k) => [
                'nama_kategorial' => $k->nama_kategorial,
                'deskripsi'       => $k->deskripsi,
            ])->toArray(),

            default => [],
        };
    }

    public function processUpload(string $moduleKey, UploadedFile $file, string $mode = 'insert'): array
    {
        $modules = $this->getModules();
        $mod = $modules[$moduleKey] ?? abort(404);
        $expectedHeaders = $mod['headers'];

        $sourcePath = $file->store('migrasi/sumber', 'local');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getSheet(0);
        $rawRows = $sheet->toArray(null, true, true, false);

        if (count($rawRows) < 2) {
            return [
                'ok'      => false,
                'message' => 'File Excel kosong atau tidak memiliki baris data (minimal isi baris ke-2 pada Sheet 1).',
            ];
        }

        $headerRow = array_map(fn ($h) => trim(strtolower((string) $h)), $rawRows[0]);
        $colMap = [];
        foreach ($expectedHeaders as $reqCol) {
            $idx = array_search($reqCol, $headerRow, true);
            if ($idx === false) {
                return [
                    'ok'      => false,
                    'message' => "Format template tidak sesuai. Kolom wajib '{$reqCol}' tidak ditemukan pada baris pertama Sheet 1.",
                ];
            }
            $colMap[$reqCol] = $idx;
        }

        $seenKeysInFile = [];
        $failedRows = [];
        $successCount = 0;
        $totalProcessed = 0;

        for ($r = 1; $r < count($rawRows); $r++) {
            $raw = $rawRows[$r];
            $rowAssoc = [];
            $isEmptyRow = true;

            foreach ($expectedHeaders as $colName) {
                $val = $raw[$colMap[$colName]] ?? null;
                $strVal = is_null($val) ? '' : trim((string) $val);
                if ($strVal !== '') {
                    $isEmptyRow = false;
                }
                $rowAssoc[$colName] = $strVal;
            }

            if ($isEmptyRow) {
                continue;
            }

            $totalProcessed++;
            $excelRowNumber = $r + 1;

            $result = $this->validateAndPersistRow($moduleKey, $rowAssoc, $mode, $seenKeysInFile, $excelRowNumber);

            if ($result['valid']) {
                $successCount++;
            } else {
                $rowAssoc['Keterangan_Error'] = "Baris {$excelRowNumber}: " . implode('; ', $result['errors']);
                $failedRows[] = $rowAssoc;
            }
        }

        $failCount = count($failedRows);
        $errorFilePath = null;

        if ($failCount > 0) {
            $errorFilePath = $this->generateErrorExcel($moduleKey, $expectedHeaders, $failedRows);
        }

        $status = $failCount === 0
            ? 'Sukses'
            : ($successCount > 0 ? 'Sebagian Gagal' : 'Gagal');

        return [
            'ok'            => true,
            'modul'         => $moduleKey,
            'nama_modul'    => $mod['title'],
            'mode'          => $mode,
            'nama_file'     => $file->getClientOriginalName(),
            'file_sumber'   => $sourcePath,
            'file_error'    => $errorFilePath,
            'total_baris'   => $totalProcessed,
            'jumlah_sukses' => $successCount,
            'jumlah_gagal'  => $failCount,
            'status'        => $status,
            'error_preview' => array_slice(array_column($failedRows, 'Keterangan_Error'), 0, 10),
        ];
    }

    private function validateAndPersistRow(string $moduleKey, array &$row, string $mode, array &$seenKeysInFile, int $rowNum): array
    {
        $errors = [];

        if ($moduleKey === 'sektor') {
            $nama = $row['nama_wilayah'];
            if ($nama === '') {
                $errors[] = 'nama_wilayah wajib diisi';
            }
            $normKey = mb_strtolower($nama);
            if ($nama !== '' && isset($seenKeysInFile[$normKey])) {
                $errors[] = "Data ganda di dalam file Excel (nama_wilayah '{$nama}' sudah muncul di baris {$seenKeysInFile[$normKey]})";
            }

            $existing = $nama !== '' ? Sektor::whereRaw('LOWER(nama_wilayah) = ?', [$normKey])->first() : null;
            if ($existing && $mode === 'insert') {
                $errors[] = "Data ganda di database (Sektor '{$nama}' sudah terdaftar; aktifkan mode 'Update & Insert' untuk memperbarui)";
            }

            if (!empty($errors)) {
                return ['valid' => false, 'errors' => $errors];
            }

            $seenKeysInFile[$normKey] = $rowNum;
            $payload = [
                'nama_wilayah'     => $nama,
                'kategori_wilayah' => $row['kategori_wilayah'] ?: null,
                'deskripsi'        => $row['deskripsi'] ?: null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Sektor::create($payload);
            }

            return ['valid' => true, 'errors' => []];
        }

        if ($moduleKey === 'jemaat') {
            $nik = preg_replace('/\s+/', '', $row['nik']);
            $row['nik'] = $nik;

            if ($nik === '') {
                $errors[] = 'nik wajib diisi';
            } elseif (!preg_match('/^\d{16}$/', $nik)) {
                $errors[] = 'nik harus berupa 16 digit angka';
            }

            if ($row['nama'] === '') {
                $errors[] = 'nama wajib diisi';
            }

            $jk = strtoupper($row['jenis_kelamin']);
            if (!in_array($jk, ['L', 'P'], true)) {
                $errors[] = "jenis_kelamin harus 'L' atau 'P'";
            }

            $sektorId = null;
            if ($row['nama_sektor'] !== '') {
                $sektor = Sektor::whereRaw('LOWER(nama_wilayah) = ?', [mb_strtolower($row['nama_sektor'])])->first();
                if (!$sektor) {
                    $errors[] = "nama_sektor '{$row['nama_sektor']}' tidak ditemukan di master Sektor";
                } else {
                    $sektorId = $sektor->id;
                }
            }

            $allowedKawin = ['Belum Menikah', 'Menikah', 'Cerai', 'Janda', 'Duda'];
            $statusKawin = $row['status_perkawinan'] !== '' ? $this->matchCaseInsensitive($row['status_perkawinan'], $allowedKawin) : null;
            if ($row['status_perkawinan'] !== '' && !$statusKawin) {
                $errors[] = "status_perkawinan tidak valid (pilih: Belum Menikah, Menikah, Cerai, Janda, Duda)";
            }

            $allowedAnggota = ['Aktif', 'Tidak Aktif', 'Pindah', 'Meninggal'];
            $statusAnggota = $row['status_keanggotaan'] !== '' ? $this->matchCaseInsensitive($row['status_keanggotaan'], $allowedAnggota) : 'Aktif';
            if ($row['status_keanggotaan'] !== '' && !$statusAnggota) {
                $errors[] = "status_keanggotaan tidak valid (pilih: Aktif, Tidak Aktif, Pindah, Meninggal)";
            }

            if ($row['email'] !== '' && !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'format email tidak valid';
            }

            $tglLahir = $this->parseDateValue($row['tanggal_lahir'], 'tanggal_lahir', $errors);
            $tglGabung = $this->parseDateValue($row['tanggal_bergabung'], 'tanggal_bergabung', $errors);
            $tglBaptis = $this->parseDateValue($row['tanggal_baptis'], 'tanggal_baptis', $errors);
            $tglSidi = $this->parseDateValue($row['tanggal_sidi'], 'tanggal_sidi', $errors);

            $statusBaptis = $this->parseBooleanIndo($row['status_baptis']);
            $statusSidi = $this->parseBooleanIndo($row['status_sidi']);

            if ($nik !== '' && isset($seenKeysInFile[$nik])) {
                $errors[] = "NIK ganda di dalam file Excel (NIK '{$nik}' sudah ada pada baris {$seenKeysInFile[$nik]})";
            }

            $existing = $nik !== '' ? Jemaat::where('nik', $nik)->first() : null;
            if ($existing && $mode === 'insert') {
                $errors[] = "NIK ganda di database (NIK '{$nik}' atas nama {$existing->nama} sudah terdaftar; gunakan mode 'Update & Insert' untuk memperbarui)";
            }

            if (!empty($errors)) {
                return ['valid' => false, 'errors' => $errors];
            }

            $seenKeysInFile[$nik] = $rowNum;
            $payload = [
                'id_sektor'           => $sektorId,
                'nik'                 => $nik,
                'nama'                => $row['nama'],
                'jenis_kelamin'       => $jk,
                'tempat_lahir'        => $row['tempat_lahir'] ?: null,
                'tanggal_lahir'       => $tglLahir,
                'alamat'              => $row['alamat'] ?: null,
                'no_tlp'              => $row['no_tlp'] ?: null,
                'email'               => $row['email'] ?: null,
                'status_perkawinan'   => $statusKawin,
                'status_keanggotaan'  => $statusAnggota,
                'tanggal_bergabung'   => $tglGabung,
                'status_baptis'       => $statusBaptis,
                'tanggal_baptis'      => $statusBaptis ? $tglBaptis : null,
                'status_sidi'         => $statusSidi,
                'tanggal_sidi'        => $statusSidi ? $tglSidi : null,
                'pekerjaan'           => $row['pekerjaan'] ?: null,
                'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?: null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Jemaat::create($payload);
            }

            return ['valid' => true, 'errors' => []];
        }

        if ($moduleKey === 'kategori_inventaris') {
            $nama = $row['nama_kategori'];
            if ($nama === '') {
                $errors[] = 'nama_kategori wajib diisi';
            }
            $normKey = mb_strtolower($nama);
            if ($nama !== '' && isset($seenKeysInFile[$normKey])) {
                $errors[] = "Data ganda di dalam file Excel (nama_kategori '{$nama}' sudah muncul di baris {$seenKeysInFile[$normKey]})";
            }

            $existing = $nama !== '' ? KategoriInventaris::whereRaw('LOWER(nama_kategori) = ?', [$normKey])->first() : null;
            if ($existing && $mode === 'insert') {
                $errors[] = "Data ganda di database (Kategori '{$nama}' sudah terdaftar)";
            }

            if (!empty($errors)) {
                return ['valid' => false, 'errors' => $errors];
            }

            $seenKeysInFile[$normKey] = $rowNum;
            $payload = [
                'nama_kategori' => $nama,
                'deskripsi'     => $row['deskripsi'] ?: null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                KategoriInventaris::create($payload);
            }

            return ['valid' => true, 'errors' => []];
        }

        if ($moduleKey === 'inventaris') {
            $namaBarang = $row['nama_barang'];
            if ($namaBarang === '') {
                $errors[] = 'nama_barang wajib diisi';
            }

            $kategoriId = null;
            if ($row['nama_kategori'] === '') {
                $errors[] = 'nama_kategori wajib diisi';
            } else {
                $kat = KategoriInventaris::whereRaw('LOWER(nama_kategori) = ?', [mb_strtolower($row['nama_kategori'])])->first();
                if (!$kat) {
                    $errors[] = "nama_kategori '{$row['nama_kategori']}' tidak ditemukan di master Kategori Inventaris";
                } else {
                    $kategoriId = $kat->id;
                }
            }

            if ($row['jumlah'] === '' || !is_numeric($row['jumlah']) || (int) $row['jumlah'] < 1) {
                $errors[] = 'jumlah wajib berupa angka minimal 1';
            }

            $allowedKondisi = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
            $kondisi = $this->matchCaseInsensitive($row['kondisi'], $allowedKondisi);
            if (!$kondisi) {
                $errors[] = "kondisi harus salah satu dari: Baik, Rusak Ringan, Rusak Berat";
            }

            $tglPerolehan = $this->parseDateValue($row['tanggal_perolehan'], 'tanggal_perolehan', $errors);

            $dupKey = mb_strtolower($namaBarang) . '|' . mb_strtolower($row['lokasi']);
            if ($namaBarang !== '' && isset($seenKeysInFile[$dupKey])) {
                $errors[] = "Barang ganda di dalam file Excel ('{$namaBarang}' di lokasi sama sudah ada pada baris {$seenKeysInFile[$dupKey]})";
            }

            $existing = ($namaBarang !== '' && $kategoriId)
                ? Inventaris::whereRaw('LOWER(nama_barang) = ?', [mb_strtolower($namaBarang)])
                    ->whereRaw('LOWER(COALESCE(lokasi, "")) = ?', [mb_strtolower($row['lokasi'])])
                    ->first()
                : null;

            if ($existing && $mode === 'insert') {
                $errors[] = "Barang ganda di database ('{$namaBarang}' pada lokasi tersebut sudah terdaftar)";
            }

            if (!empty($errors)) {
                return ['valid' => false, 'errors' => $errors];
            }

            $seenKeysInFile[$dupKey] = $rowNum;
            $payload = [
                'id_kategori_inventaris' => $kategoriId,
                'id_user'                => Auth::id(),
                'nama_barang'            => $namaBarang,
                'jumlah'                 => (int) $row['jumlah'],
                'kondisi'                => $kondisi,
                'lokasi'                 => $row['lokasi'] ?: null,
                'tanggal_perolehan'      => $tglPerolehan,
                'keterangan'             => $row['keterangan'] ?: null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Inventaris::create($payload);
            }

            return ['valid' => true, 'errors' => []];
        }

        if ($moduleKey === 'phmj') {
            $jabatanNama = $row['nama_jabatan'];
            $namaPengurus = $row['nama'];

            if ($jabatanNama === '') {
                $errors[] = 'nama_jabatan wajib diisi';
            }
            if ($namaPengurus === '') {
                $errors[] = 'nama pengurus wajib diisi';
            }

            $periodeMulai = $this->parseDateValue($row['periode_mulai'], 'periode_mulai', $errors);
            if ($row['periode_mulai'] === '') {
                $errors[] = 'periode_mulai wajib diisi (YYYY-MM-DD)';
            }
            $periodeSelesai = $this->parseDateValue($row['periode_selesai'], 'periode_selesai', $errors);

            $jemaatId = null;
            $nikJemaat = preg_replace('/\s+/', '', $row['nik_jemaat']);
            if ($nikJemaat !== '') {
                $jemaat = Jemaat::where('nik', $nikJemaat)->first();
                if (!$jemaat) {
                    $errors[] = "nik_jemaat '{$nikJemaat}' tidak ditemukan di Data Jemaat";
                } else {
                    $jemaatId = $jemaat->id;
                }
            }

            $status = $row['status'] !== '' ? $this->matchCaseInsensitive($row['status'], ['Aktif', 'Non-Aktif']) : 'Aktif';
            if ($row['status'] !== '' && !$status) {
                $errors[] = "status harus 'Aktif' atau 'Non-Aktif'";
            }

            $dupKey = mb_strtolower($namaPengurus) . '|' . mb_strtolower($jabatanNama) . '|' . ($periodeMulai ?? '');
            if ($namaPengurus !== '' && isset($seenKeysInFile[$dupKey])) {
                $errors[] = "Data PHMJ ganda di dalam file Excel (sudah muncul di baris {$seenKeysInFile[$dupKey]})";
            }

            if (!empty($errors)) {
                return ['valid' => false, 'errors' => $errors];
            }

            $jabatan = PhmjJabatan::firstOrCreate(
                ['nama_jabatan' => $jabatanNama],
                ['deskripsi' => null]
            );

            $existing = Phmj::whereRaw('LOWER(nama) = ?', [mb_strtolower($namaPengurus)])
                ->where('id_phmj_jabatan', $jabatan->id)
                ->whereDate('periode_mulai', $periodeMulai)
                ->first();

            if ($existing && $mode === 'insert') {
                return ['valid' => false, 'errors' => ["Data PHMJ ganda di database ('{$namaPengurus}' - '{$jabatanNama}' periode tersebut sudah terdaftar)"]];
            }

            $seenKeysInFile[$dupKey] = $rowNum;
            $payload = [
                'id_jemaat'       => $jemaatId,
                'nama'            => $namaPengurus,
                'id_phmj_jabatan' => $jabatan->id,
                'periode_mulai'   => $periodeMulai,
                'periode_selesai' => $periodeSelesai,
                'status'          => $status,
                'deskripsi'       => $row['deskripsi'] ?: null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Phmj::create($payload);
            }

            return ['valid' => true, 'errors' => []];
        }

        if ($moduleKey === 'kategorial') {
            $nama = $row['nama_kategorial'];
            if ($nama === '') {
                $errors[] = 'nama_kategorial wajib diisi';
            }
            $normKey = mb_strtolower($nama);
            if ($nama !== '' && isset($seenKeysInFile[$normKey])) {
                $errors[] = "Data ganda di dalam file Excel (nama_kategorial '{$nama}' sudah muncul di baris {$seenKeysInFile[$normKey]})";
            }

            $existing = $nama !== '' ? Kategorial::whereRaw('LOWER(nama_kategorial) = ?', [$normKey])->first() : null;
            if ($existing && $mode === 'insert') {
                $errors[] = "Data ganda di database (Kategorial '{$nama}' sudah terdaftar)";
            }

            if (!empty($errors)) {
                return ['valid' => false, 'errors' => $errors];
            }

            $seenKeysInFile[$normKey] = $rowNum;
            $payload = [
                'nama_kategorial' => $nama,
                'deskripsi'       => $row['deskripsi'] ?: null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Kategorial::create($payload);
            }

            return ['valid' => true, 'errors' => []];
        }

        return ['valid' => false, 'errors' => ['Modul tidak dikenali']];
    }

    private function generateErrorExcel(string $moduleKey, array $headers, array $failedRows): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data_Migrasi');

        $allHeaders = array_merge($headers, ['Keterangan_Error']);
        foreach ($allHeaders as $colIdx => $hName) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue($colLetter . '1', $hName);
            $isErrorCol = ($hName === 'Keterangan_Error');
            $sheet->getStyle($colLetter . '1')->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $isErrorCol ? 'DC2626' : '14305A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $r = 2;
        foreach ($failedRows as $fRow) {
            foreach ($allHeaders as $colIdx => $key) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
                $val = $fRow[$key] ?? ''; if ($key !== 'Keterangan_Error' && is_string($val) && preg_match('/^[=+\-@]/', $val)) { $val = "'" . $val; }
                $sheet->setCellValueExplicit($colLetter . $r, (string) $val, DataType::TYPE_STRING);
                if ($key === 'Keterangan_Error') {
                    $sheet->getStyle($colLetter . $r)->applyFromArray([
                        'font' => ['color' => ['rgb' => '991B1B'], 'bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                    ]);
                }
            }
            $r++;
        }

        $fileName = 'migrasi/errors/gagal-' . $moduleKey . '-' . now()->format('Ymd-His') . '.xlsx';
        $fullPath = Storage::disk('local')->path($fileName);
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($fullPath);

        return $fileName;
    }

    private function parseDateValue(string $val, string $field, array &$errors): ?string
    {
        if ($val === '') {
            return null;
        }

        try {
            if (is_numeric($val)) {
                return ExcelDate::excelToDateTimeObject((float) $val)->format('Y-m-d');
            }
            return Carbon::parse($val)->format('Y-m-d');
        } catch (\Throwable $e) {
            $errors[] = "format {$field} ('{$val}') tidak valid, gunakan YYYY-MM-DD";
            return null;
        }
    }

    private function parseBooleanIndo(string $val): bool
    {
        $norm = mb_strtolower(trim($val));
        return in_array($norm, ['ya', 'yes', '1', 'true', 'sudah', 'y'], true);
    }

    private function matchCaseInsensitive(string $input, array $allowed): ?string
    {
        $norm = mb_strtolower(trim($input));
        foreach ($allowed as $opt) {
            if (mb_strtolower($opt) === $norm) {
                return $opt;
            }
        }
        return null;
    }
}
