<?php

namespace Database\Seeders;
use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Brand::create([
            'name' => 'Quetzal',
            'description' => 'Marca de café y productos de origen guatemalteco.'
        ]);

        Brand::create([
            'name' => 'Volcán',
            'description' => 'Marca inspirada en los paisajes volcánicos de Guatemala.'
        ]);

        Brand::create([
            'name' => 'Maya',
            'description' => 'Marca inspirada en la tradición cafetera de Guatemala.'
        ]);
    }
}
