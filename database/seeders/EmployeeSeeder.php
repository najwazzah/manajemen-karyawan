<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'nama' => 'Andi Saputra',
                'email' => 'andi@example.com',
                'nomor_telepon' => '081234567890',
                'tanggal_lahir' => '1995-04-12',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
                'tanggal_masuk' => '2022-03-01',
                'department_id' => 1,
                'position_id' => 1,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'nomor_telepon' => '081298765432',
                'tanggal_lahir' => '1992-07-21',
                'alamat' => 'Jl. Sudirman No. 25, Jakarta',
                'tanggal_masuk' => '2021-08-15',
                'department_id' => 2,
                'position_id' => 1,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
