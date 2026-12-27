<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        SchoolProfile::query()->firstOrCreate(
            ['profile_key' => 'main'],
            ['name' => 'SMK Negeri 1 Kota Ternate'],
        );
    }
}
