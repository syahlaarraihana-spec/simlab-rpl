<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nis_nip' => '198001012005011001',
            'name' => 'Laboran RPL',
            'email' => 'laboran@simlab.test',
            'password' => 'password',
            'role' => 'laboran',
        ]);

        User::create([
            'nis_nip' => '2526001',
            'name' => 'Siswa Satu',
            'email' => 'siswa1@simlab.test',
            'password' => 'password',
            'role' => 'siswa',
        ]);

        User::create([
            'nis_nip' => '2526002',
            'name' => 'Siswa Dua',
            'email' => 'siswa2@simlab.test',
            'password' => 'lia123',
            'role' => 'siswa',
        ]);
    }
}