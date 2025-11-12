<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departments')->insert([
            ['nama' => 'Keuangan', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'SDM', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Produksi', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
