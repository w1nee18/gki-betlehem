<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Seed role Bendahara dan Jemaat.
     * Menggunakan firstOrCreate agar idempotent (aman dijalankan berulang kali).
     */
    public function run(): void
    {
        Role::firstOrCreate(['nama_role' => 'Bendahara']);
        Role::firstOrCreate(['nama_role' => 'Jemaat']);

        $this->command->info('Role Bendahara dan Jemaat berhasil ditambahkan.');
    }
}
