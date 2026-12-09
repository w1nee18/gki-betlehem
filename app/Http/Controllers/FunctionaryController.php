<?php

namespace App\Http\Controllers;

use App\Models\Kategorial;
use App\Models\Phmj;
use App\Models\Sektor;
use Illuminate\Support\Facades\Cache;

class FunctionaryController extends Controller
{
    public function phmj()
    {
        $data = Cache::remember('public_phmj_data', 600, function () {
            $phmjList = Phmj::with('jabatan')->where('status', 'Aktif')->get();

            $ketua = $phmjList->first(function ($item) {
                return $item->jabatan
                    && strtolower($item->jabatan->nama_jabatan) === 'ketua majelis jemaat';
            });

            $officers = $phmjList->filter(function ($item) {
                if (!$item->jabatan) {
                    return false;
                }
                $jabatan = strtolower($item->jabatan->nama_jabatan);
                return in_array($jabatan, [
                    'wakil ketua majelis jemaat',
                    'sekretaris majelis jemaat',
                    'wakil sekretaris majelis jemaat',
                    'bendahara majelis jemaat',
                ]);
            })->sortBy(function ($item) {
                $jabatan = strtolower($item->jabatan->nama_jabatan);
                if (str_contains($jabatan, 'wakil ketua'))      return 1;
                if ($jabatan === 'sekretaris majelis jemaat')   return 2;
                if (str_contains($jabatan, 'wakil sekretaris')) return 3;
                if (str_contains($jabatan, 'bendahara'))        return 4;
                return 5;
            });

            $urusanInfo = [
                'PSDMKP' => 'Pengembangan Sumber Daya Manusia & Kelembagaan Pelayanan',
                'MPPK'   => 'Misi, Pelayanan, Pekabaran Injil & Koinonia',
                'PPJ'    => 'Pembinaan & Pendidikan Jemaat',
                'PKK'    => 'Pelayanan Keluarga & Kategorial',
                'AEKP'   => 'Anggaran, Ekonomi, Kesehatan & Properti',
            ];

            $urusanMembers = $phmjList->filter(function ($item) {
                return $item->jabatan
                    && str_contains(strtolower($item->jabatan->nama_jabatan), 'urusan');
            })->groupBy(function ($item) {
                $parts = explode('Urusan', $item->jabatan->nama_jabatan);
                return trim(end($parts));
            });

            $defaultLogo = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23d1c4ae"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>';

            return compact('phmjList', 'ketua', 'officers', 'urusanInfo', 'urusanMembers', 'defaultLogo');
        });

        return view('pages.functionaries.phmj', $data);
    }

    public function categorical()
    {
        $kategoricalList = Cache::remember('public_categorical_data', 600, function () {
            return Kategorial::orderBy('nama_kategorial')->get();
        });

        return view('pages.functionaries.categorical', compact('kategoricalList'));
    }

    public function coordinator()
    {
        $sektorList = Cache::remember('public_coordinator_data', 600, function () {
            return Sektor::with('koordinator')->get();
        });

        return view('pages.functionaries.coordinator', compact('sektorList'));
    }
}