<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use Illuminate\Database\Seeder;

class NewsCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Berita', 'slug' => 'berita'],
            ['name' => 'Kegiatan', 'slug' => 'kegiatan'],
            ['name' => 'Prestasi', 'slug' => 'prestasi'],
        ] as $category) {
            NewsCategory::query()->firstOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']],
            );
        }
    }
}
