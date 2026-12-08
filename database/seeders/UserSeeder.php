<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['name' => 'Ketua Panitia',     'email' => 'ketua@gdss.test',       'role' => 'ketua',       'level' => 3],
            ['name' => 'Bendahara',         'email' => 'bendahara@gdss.test',   'role' => 'bendahara',   'level' => 2],
            ['name' => 'Koordinator Acara', 'email' => 'koordinator@gdss.test', 'role' => 'koordinator', 'level' => 1],
        ];

        foreach ($akun as $a) {
            User::updateOrCreate(
                ['email' => $a['email']],
                [
                    'name' => $a['name'],
                    'role' => $a['role'],
                    'level' => $a['level'],
                    'password' => Hash::make('password'), // ganti sebelum demo/hosting
                ]
            );
        }
    }
}
