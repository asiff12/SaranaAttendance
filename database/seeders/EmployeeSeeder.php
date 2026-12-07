<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Site;    
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $sites = Site::pluck('id', 'name'); // ['Site Jakarta' => 1, 'Site Surabaya' => 2]

        $data = [
            ['OS-001', 'Budi Santoso',   'Site Jakarta'],
            ['OS-002', 'Siti Rahayu',    'Site Jakarta'],
            ['OS-003', 'Agus Prasetyo',  'Site Jakarta'],
            ['OS-004', 'Dewi Lestari',   'Site Surabaya'],
            ['OS-005', 'Rudi Hartono',   'Site Surabaya'],
            ['OS-006', 'Nina Wulandari', 'Site Surabaya'],
        ];

        foreach ($data as [$code, $name, $siteName]) {
            Employee::firstOrCreate(
                ['employee_code' => $code],
                ['full_name' => $name, 'site_id' => $sites[$siteName]]
            );
        }
    }
}
