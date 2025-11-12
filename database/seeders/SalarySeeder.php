<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Salary;

class SalarySeeder extends Seeder
{
    public function run(): void
    {
        Salary::create([
            'employee_id' => 1,
            'bulan' => '2025-10',
            'gaji_pokok' => 8000000,
            'tunjangan' => 1000000,
            'potongan' => 500000,
            'total_gaji' => 8500000,
        ]);

        Salary::create([
            'employee_id' => 1,
            'bulan' => '2025-10',
            'gaji_pokok' => 5000000,
            'tunjangan' => 700000,
            'potongan' => 300000,
            'total_gaji' => 5400000,
        ]);
    }
}
