<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Region::create([
            'name' => 'Antigua',
            'description' => 'Región cafetera reconocida por sus suelos volcánicos y cafés de gran calidad.'
        ]);

        Region::create([
            'name' => 'Huehuetenango',
            'description' => 'Región de gran altitud que produce cafés de perfiles complejos y afrutados.'
        ]);

        Region::create([
            'name' => 'Cobán',
            'description' => 'Región caracterizada por su clima húmedo y cafés de notas suaves.'
        ]);

        Region::create([
            'name' => 'Atitlán',
            'description' => 'Región cafetera situada alrededor del lago Atitlán, con suelos volcánicos.'
        ]);
    }
}
