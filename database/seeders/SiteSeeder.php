<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Site;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Site Jakarta', 'Site Surabaya'] as $name) {
            Site::firstOrCreate(['name' => $name]);
        }
    }
}
