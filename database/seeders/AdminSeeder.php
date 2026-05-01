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
        $admin = Role::create(['nama_role' => 'Admin']);
        $sekretaris = Role::create(['nama_role' => 'Sekretaris']);

        User::create([
            'id_role' => $admin->id,
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@gkibetlehem.com',
            'password' => Hash::make('password123'),
            'no_hp' => '081234567890',
            'alamat' => 'GKI Betlehem',
            'jenis_kelamin' => 'Laki-laki',
        ]);

        User::create([
            'id_role' => $sekretaris->id,
            'nama' => 'Sekretaris',
            'username' => 'sekretaris',
            'email' => 'sekretaris@gkibetlehem.com',
            'password' => Hash::make('sekretaris123'),
            'no_hp' => '089876543210',
            'alamat' => 'GKI Betlehem',
            'jenis_kelamin' => 'Perempuan',
        ]);
    }
}
