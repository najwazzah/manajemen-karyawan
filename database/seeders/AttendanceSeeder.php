<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        Attendance::create([
            'employee_id' => 1,
            'tanggal' => '2025-10-30',
            'waktu_masuk' => '08:00:00',
            'waktu_keluar' => '17:00:00',
            'status_absensi' => 'hadir',
        ]);

        Attendance::create([
            'employee_id' => 2,
            'tanggal' => '2025-10-30',
            'waktu_masuk' => '08:15:00',
            'waktu_keluar' => '17:00:00',
            'status_absensi' => 'hadir',
        ]);
    }
}
