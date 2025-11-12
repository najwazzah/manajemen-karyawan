<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            ['nama' => 'Manager', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Staff', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Supervisor', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
