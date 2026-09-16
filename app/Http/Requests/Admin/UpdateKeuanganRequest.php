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
            'jenis_transaksi'      => 'required|in:Pemasukan,Pengeluaran',
            'jumlah'               => 'required|numeric|min:1',
            'tanggal_transaksi'    => 'required|date',
            'keterangan'           => 'nullable|string',
            'bukti_transaksi'      => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:3072',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->id_kategori_keuangan && $this->jenis_transaksi) {
                $kategori = KategoriKeuangan::find($this->id_kategori_keuangan);
                if ($kategori && $kategori->jenis !== $this->jenis_transaksi) {
                    $validator->errors()->add(
                        'id_kategori_keuangan',
                        "Kategori '{$kategori->nama_kategori}' bertipe {$kategori->jenis}, tidak cocok dengan jenis transaksi {$this->jenis_transaksi}."
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'id_kategori_keuangan.required' => 'Kategori keuangan wajib dipilih.',
            'id_kategori_keuangan.exists'   => 'Kategori keuangan tidak valid.',
            'jenis_transaksi.required'      => 'Jenis transaksi wajib dipilih (Pemasukan / Pengeluaran).',
            'jumlah.required'               => 'Jumlah nominal wajib diisi.',
            'jumlah.numeric'                => 'Jumlah nominal harus berupa angka.',
            'jumlah.min'                    => 'Jumlah nominal minimal Rp 1.',
            'tanggal_transaksi.required'    => 'Tanggal transaksi wajib diisi.',
            'bukti_transaksi.mimes'         => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
            'bukti_transaksi.max'           => 'Ukuran bukti transaksi maksimal 3MB.',
        ];
    }
}
