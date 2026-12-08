<?php

namespace App\Http\Requests;

use App\Models\PengajuanSakramen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePengajuanSakramenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fileRuleReq = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
        $fileRuleOpt = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';

        $rules = [
            'jenis_sakramen'      => 'required|in:Baptis,Sidi,Pernikahan,Pemakaman',
            'tanggal_pelaksanaan' => 'nullable|date',
            'tempat'              => 'nullable|string|max:150',
        ];

        if ($this->jenis_sakramen === 'Baptis') {
            $rules = array_merge($rules, [
                'nama_calon_baptis'   => 'required|string|max:120',
                'tempat_lahir_calon'  => 'required|string|max:100',
                'tanggal_lahir_calon' => 'required|date',
                'jenis_kelamin_calon' => 'required|in:L,P',
                'nama_ayah'           => 'nullable|string|max:120',
                'nama_ibu'            => 'nullable|string|max:120',
                'doc_kk'              => $fileRuleReq,
                'doc_akta_nikah_ortu' => $fileRuleReq,
                'doc_akta_lahir'      => $fileRuleOpt,
            ]);
        }

        if ($this->jenis_sakramen === 'Sidi') {
            $rules = array_merge($rules, [
                'nama_peserta_sidi'     => 'required|string|max:120',
                'tempat_lahir_sidi'     => 'required|string|max:100',
                'tanggal_lahir_sidi'    => 'required|date',
                'nomor_surat_baptis'    => 'required|string|max:100',
                'tanggal_surat_baptis'  => 'required|date',
                'gereja_baptis'         => 'required|string|max:150',
                'angkatan_katekisasi'   => 'nullable|string|max:100',
                'doc_surat_baptis'      => $fileRuleReq,
                'doc_kk'                => $fileRuleReq,
                'doc_akta_lahir'        => $fileRuleReq,
            ]);
        }

        if ($this->jenis_sakramen === 'Pernikahan') {
            $rules = array_merge($rules, [
                'nama_mempelai_pria'    => 'required|string|max:120',
                'nama_mempelai_wanita'  => 'required|string|max:120',
                'nik_pasangan'          => 'nullable|string|digits:16',
                'asal_gereja_pasangan'  => 'required|string|max:150',
                'alamat_pasangan'       => 'nullable|string|max:300',
                'nama_saksi_1'          => 'required|string|max:120',
                'nama_saksi_2'          => 'nullable|string|max:120',
                'doc_surat_baptis_nikah'=> $fileRuleReq,
                'doc_surat_sidi_nikah'  => $fileRuleReq,
                'doc_kk_nikah'          => $fileRuleReq,
                'doc_ktp_pasangan'      => $fileRuleReq,
                'doc_akta_lahir_nikah'  => $fileRuleReq,
                'doc_surat_n1_n4'       => $fileRuleReq,
                'doc_pas_foto'          => 'required|file|mimes:jpg,jpeg,png|max:5120',
            ]);
        }

        if ($this->jenis_sakramen === 'Pemakaman') {
            $rules = array_merge($rules, [
                'nama_almarhum'      => 'required|string|max:120',
                'nik_almarhum'       => 'nullable|string|digits:16',
                'tanggal_wafat'      => 'required|date',
                'jam_wafat'          => 'nullable|string|max:20',
                'tempat_meninggal'   => 'required|string|max:150',
                'tempat_pemakaman'   => 'required|string|max:150',
                'nama_penanggung_jawab'   => 'required|string|max:120',
                'kontak_penanggung_jawab' => 'required|string|max:30',
                'doc_ktp_kk_almarhum'     => $fileRuleReq,
                'doc_surat_kematian'      => $fileRuleReq,
            ]);
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $jemaat = Auth::user()?->jemaat;
            if (!$jemaat) {
                return;
            }

            $sudahBaptisDb = in_array(strtolower((string) $jemaat->status_baptis), ['sudah', 'sudah baptis', 'ya', '1']);
            $punyaBerkasBaptis = !empty($jemaat->berkas_baptis);
            $punyaPengajuanBaptisDisetujui = PengajuanSakramen::where('id_jemaat', $jemaat->id)
                ->where('jenis_sakramen', 'Baptis')
                ->whereIn('status', ['Disetujui', 'Selesai'])
                ->exists();

            $sudahSidiDb = in_array(strtolower((string) $jemaat->status_sidi), ['sudah', 'sudah sidi', 'ya', '1']);
            $punyaBerkasSidi = !empty($jemaat->berkas_sidi);
            $punyaPengajuanSidiDisetujui = PengajuanSakramen::where('id_jemaat', $jemaat->id)
                ->where('jenis_sakramen', 'Sidi')
                ->whereIn('status', ['Disetujui', 'Selesai'])
                ->exists();

            if ($this->jenis_sakramen === 'Sidi') {
                $adaBuktiBaptis = $sudahBaptisDb || $punyaBerkasBaptis || $punyaPengajuanBaptisDisetujui || $this->hasFile('doc_surat_baptis');
                if (!$adaBuktiBaptis) {
                    $validator->errors()->add('jenis_sakramen', 'Prasyarat Peneguhan Sidi belum terpenuhi: data/berkas Baptisan Kudus Anda belum tercatat. Silakan ajukan Baptis terlebih dahulu atau unggah Surat Baptis.');
                }
            }

            if ($this->jenis_sakramen === 'Pernikahan') {
                $adaBuktiBaptis = $sudahBaptisDb || $punyaBerkasBaptis || $punyaPengajuanBaptisDisetujui || $this->hasFile('doc_surat_baptis_nikah');
                $adaBuktiSidi   = $sudahSidiDb || $punyaBerkasSidi || $punyaPengajuanSidiDisetujui || $this->hasFile('doc_surat_sidi_nikah');

                if (!$adaBuktiBaptis || !$adaBuktiSidi) {
                    $validator->errors()->add('jenis_sakramen', 'Prasyarat Pemberkatan Pernikahan belum terpenuhi: pemohon wajib sudah Baptis & Sidi serta melampirkan Surat Baptis dan Surat Sidi.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'jenis_sakramen.required'          => 'Jenis pelayanan sakramen wajib dipilih.',
            'nama_calon_baptis.required'       => 'Nama calon yang dibaptis wajib diisi.',
            'tempat_lahir_calon.required'      => 'Tempat lahir calon baptis wajib diisi.',
            'tanggal_lahir_calon.required'     => 'Tanggal lahir calon baptis wajib diisi.',
            'jenis_kelamin_calon.required'     => 'Jenis kelamin calon baptis wajib dipilih.',
            'doc_kk.required'                  => 'Dokumen Kartu Keluarga (KK) wajib diunggah.',
            'doc_akta_nikah_ortu.required'     => 'Dokumen Akta Nikah / Akte Kawin Orang Tua wajib diunggah.',
            'nama_peserta_sidi.required'       => 'Nama lengkap peserta Sidi wajib diisi.',
            'tempat_lahir_sidi.required'       => 'Tempat lahir peserta Sidi wajib diisi.',
            'tanggal_lahir_sidi.required'      => 'Tanggal lahir peserta Sidi wajib diisi.',
            'nomor_surat_baptis.required'      => 'Nomor Surat Baptis wajib diisi.',
            'tanggal_surat_baptis.required'    => 'Tanggal Surat Baptis wajib diisi.',
            'gereja_baptis.required'           => 'Nama gereja tempat dibaptis wajib diisi.',
            'doc_surat_baptis.required'        => 'Dokumen Surat Baptis wajib diunggah.',
            'doc_akta_lahir.required'          => 'Dokumen Akta Kelahiran wajib diunggah.',
            'nama_mempelai_pria.required'      => 'Nama lengkap mempelai pria wajib diisi.',
            'nama_mempelai_wanita.required'    => 'Nama lengkap mempelai wanita wajib diisi.',
            'asal_gereja_pasangan.required'    => 'Asal gereja/jemaat pasangan wajib diisi.',
            'nama_saksi_1.required'            => 'Nama saksi pernikahan wajib diisi.',
            'doc_surat_baptis_nikah.required'  => 'Surat Baptis kedua mempelai wajib diunggah.',
            'doc_surat_sidi_nikah.required'    => 'Surat Sidi kedua mempelai wajib diunggah.',
            'doc_kk_nikah.required'            => 'Kartu Keluarga (KK) wajib diunggah.',
            'doc_ktp_pasangan.required'        => 'KTP kedua mempelai wajib diunggah.',
            'doc_akta_lahir_nikah.required'    => 'Akta Kelahiran kedua mempelai wajib diunggah.',
            'doc_surat_n1_n4.required'         => 'Surat Keterangan N1-N4 / Rekomendasi Gereja wajib diunggah.',
            'doc_pas_foto.required'            => 'Pas Foto berdampingan (4x6) wajib diunggah.',
            'nama_almarhum.required'           => 'Nama lengkap almarhum/almarhumah wajib diisi.',
            'tanggal_wafat.required'           => 'Tanggal meninggal dunia wajib diisi.',
            'tempat_meninggal.required'        => 'Tempat meninggal dunia wajib diisi.',
            'tempat_pemakaman.required'        => 'Rencana tempat ibadah/pemakaman wajib diisi.',
            'nama_penanggung_jawab.required'   => 'Nama keluarga penanggung jawab wajib diisi.',
            'kontak_penanggung_jawab.required' => 'Nomor kontak penanggung jawab wajib diisi.',
            'doc_ktp_kk_almarhum.required'     => 'KTP / KK Almarhum wajib diunggah.',
            'doc_surat_kematian.required'      => 'Surat Keterangan Kematian dari RS/Kelurahan wajib diunggah.',
            '*.mimes'                          => 'Format berkas harus berupa PDF, JPG, JPEG, atau PNG.',
            '*.max'                            => 'Ukuran setiap berkas maksimal 5 MB.',
        ];
    }
}
