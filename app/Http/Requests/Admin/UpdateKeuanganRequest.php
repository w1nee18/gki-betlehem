<?php

namespace App\Http\Requests\Admin;

use App\Models\KategoriKeuangan;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKeuanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori_keuangan' => 'required|exists:kategori_keuangan,id',
            'id_kebaktian'         => 'nullable|exists:kebaktian,id',
            'jenis_transaksi'      => 'nullable|in:Pemasukan,Pengeluaran',
            'jumlah'               => 'required|numeric|min:1',
            'tanggal_transaksi'    => 'required|date|before_or_equal:today',
            'keterangan'           => 'nullable|string',
            'bukti_transaksi'      => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:3072',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->id_kategori_keuangan) {
                $kategori = KategoriKeuangan::find($this->id_kategori_keuangan);
                if ($kategori && $this->jenis_transaksi && $kategori->jenis !== $this->jenis_transaksi) {
                    $validator->errors()->add(
                        'id_kategori_keuangan',
                        "Kategori '{$kategori->nama_kategori}' bertipe {$kategori->jenis}, tidak cocok dengan jenis transaksi {$this->jenis_transaksi}."
                    );
                }
            }

            if ($this->id_kebaktian) {
                $kebaktian = \App\Models\Kebaktian::find($this->id_kebaktian);
                if ($kebaktian && $kebaktian->status !== 'Selesai') {
                    $validator->errors()->add(
                        'id_kebaktian',
                        'Hanya kebaktian yang sudah berstatus selesai yang dapat dipilih untuk persembahan.'
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'id_kategori_keuangan.required'      => 'Kategori keuangan wajib dipilih.',
            'id_kategori_keuangan.exists'        => 'Kategori keuangan tidak valid.',
            'id_kebaktian.exists'                => 'Kebaktian yang dipilih tidak valid.',
            'jumlah.required'                    => 'Jumlah nominal wajib diisi.',
            'jumlah.numeric'                     => 'Jumlah nominal harus berupa angka.',
            'jumlah.min'                         => 'Jumlah nominal minimal Rp 1.',
            'tanggal_transaksi.required'         => 'Tanggal transaksi wajib diisi.',
            'tanggal_transaksi.before_or_equal'  => 'Tanggal transaksi tidak boleh di masa depan.',
            'bukti_transaksi.mimes'              => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
            'bukti_transaksi.max'                => 'Ukuran bukti transaksi maksimal 3MB.',
        ];
    }
}
