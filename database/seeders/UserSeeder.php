<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Komisaris
        User::firstOrCreate(
            ['username' => 'pusatmbi'],
            [
                'name'        => 'Komisaris MBI',
                'role'        => 'komisaris',
                'division_id' => null,
                'password'    => Hash::make('Janganlupa!99'),
            ]
        );

        $divisionId = function (string $code) {
            $division = Division::where('code', $code)->first();
            return $division ? $division->id : null;
        };

        $users = [
            ['username' => 'nxvsky77', 'name' => 'Divisi IT',        'division' => 'IT'],
            ['username' => 'ydteam77', 'name' => 'Divisi Perizinan', 'division' => 'PERIZINAN'],
            ['username' => 'billa',    'name' => 'Divisi Media',     'division' => 'MEDIA'],
            ['username' => 'sarah',    'name' => 'Divisi Manajemen', 'division' => 'MANAJEMEN'],
            ['username' => 'raka',     'name' => 'Divisi Kreatif',   'division' => 'KREATIF'],
            ['username' => 'subur',    'name' => 'Teknisi Subur',    'division' => 'TEKNISI'],
            ['username' => 'agung',    'name' => 'Teknisi Agung',    'division' => 'TEKNISI'],
            ['username' => 'aziz',     'name' => 'Helper Aziz',      'division' => 'HELPER'],
            ['username' => 'toriq',    'name' => 'Helper Toriq',     'division' => 'HELPER'],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(
                ['username' => $u['username']],
                [
                    'name'        => $u['name'],
                    'role'        => 'divisi',
                    'division_id' => $divisionId($u['division']),
                    'password'    => Hash::make('Janganlupa!99'),
                ]
            );
        }
    }
}
