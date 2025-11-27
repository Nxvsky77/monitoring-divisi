<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            ['name' => 'Divisi IT',        'code' => 'IT'],
            ['name' => 'Divisi Perizinan', 'code' => 'PERIZINAN'],
            ['name' => 'Divisi Media',     'code' => 'MEDIA'],
            ['name' => 'Divisi Manajemen', 'code' => 'MANAJEMEN'],
            ['name' => 'Divisi Kreatif',   'code' => 'KREATIF'],
            ['name' => 'Divisi Teknisi',   'code' => 'TEKNISI'],
            ['name' => 'Divisi Helper',    'code' => 'HELPER'],
        ];

        foreach ($divisions as $d) {
            Division::firstOrCreate(['code' => $d['code']], $d);
        }
    }
}
