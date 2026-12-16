<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Café',
            'description' => 'Selección de cafés de origen guatemalteco.'
        ]);

        Category::create([
            'name' => 'Cafeteras',
            'description' => 'Cafeteras para diferentes métodos de preparación.'
        ]);

        Category::create([
            'name' => 'Accesorios',
            'description' => 'Complementos y utensilios para disfrutar del café.'
        ]);
    }
}
