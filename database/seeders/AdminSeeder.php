<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole      = Role::firstOrCreate(['nama_role' => 'Admin']);
        $sekretarisRole = Role::firstOrCreate(['nama_role' => 'Sekretaris']);
        $bendaharaRole  = Role::firstOrCreate(['nama_role' => 'Bendahara']);
        $jemaatRole     = Role::firstOrCreate(['nama_role' => 'Jemaat']);

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'id_role'       => $adminRole->id,
                'nama'          => 'Administrator',
                'email'         => 'admin@gkibetlehem.com',
                'password'      => Hash::make('password123'),
                'no_hp'         => '081234567890',
                'alamat'        => 'GKI Betlehem DOK II',
                'jenis_kelamin' => 'Laki-laki',
            ]
        );

        User::firstOrCreate(
            ['username' => 'sekretaris'],
            [
                'id_role'       => $sekretarisRole->id,
                'nama'          => 'Sekretaris Jemaat',
                'email'         => 'sekretaris@gkibetlehem.com',
                'password'      => Hash::make('sekretaris123'),
                'no_hp'         => '089876543210',
                'alamat'        => 'GKI Betlehem DOK II',
                'jenis_kelamin' => 'Perempuan',
            ]
        );

        User::firstOrCreate(
            ['username' => 'bendahara'],
            [
                'id_role'       => $bendaharaRole->id,
                'nama'          => 'Bendahara Jemaat',
                'email'         => 'bendahara@gkibetlehem.com',
                'password'      => Hash::make('bendahara123'),
                'no_hp'         => '081398765432',
                'alamat'        => 'GKI Betlehem DOK II',
                'jenis_kelamin' => 'Perempuan',
            ]
        );

        $jemaatUser = User::firstOrCreate(
            ['username' => 'jemaat'],
            [
                'id_role'       => $jemaatRole->id,
                'nama'          => 'Jemaat Betlehem',
                'email'         => 'jemaat@gkibetlehem.com',
                'password'      => Hash::make('jemaat123'),
                'no_hp'         => '081234567800',
                'alamat'        => 'GKI Betlehem DOK II',
                'jenis_kelamin' => 'Laki-laki',
            ]
        );

        // Hubungkan ke profil jemaat jika belum memiliki akun user
        $firstJemaat = \App\Models\Jemaat::first();
        if ($firstJemaat && !$firstJemaat->id_user) {
            $firstJemaat->update([
                'id_user'            => $jemaatUser->id,
                'status_keanggotaan' => 'Aktif',
            ]);
        }
    }
}
