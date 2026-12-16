<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Product::create([
            'category_id' => 1,
            'brand_id' => 2,
            'region_id' => 1,
            'name' => 'Café Volcán de Agua',
            'description' => 'Café en grano de 250 g inspirado en los perfiles cafeteros de Antigua Guatemala. Presenta un tueste medio, intensidad equilibrada, cuerpo agradable y notas achocolatadas con un final suave.',
            'price' => 12.50,
            'stock' => 35,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Grano',
            'roast_type' => 'Medio',
            'intensity' => 'Media',
            'caffeine_type' => 'Normal',
            'weight' => 250
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 1,
            'region_id' => 2,
            'name' => 'Café Cumbres de Todos Santos',
            'description' => 'Café en grano de 250 g inspirado en los cafés de altura de Huehuetenango. Su tueste claro y su intensidad suave ofrecen un perfil delicado, con matices cítricos y una acidez brillante.',
            'price' => 14.00,
            'stock' => 28,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Grano',
            'roast_type' => 'Claro',
            'intensity' => 'Suave',
            'caffeine_type' => 'Normal',
            'weight' => 250
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 3,
            'region_id' => 3,
            'name' => 'Café Neblina Alta Verapaz',
            'description' => 'Café molido de 250 g inspirado en los perfiles cafeteros de Cobán. Con tueste medio e intensidad media, ofrece una taza equilibrada, con textura sedosa y notas de cacao y frutos secos.',
            'price' => 13.50,
            'stock' => 24,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Molido',
            'roast_type' => 'Medio',
            'intensity' => 'Media',
            'caffeine_type' => 'Normal',
            'weight' => 250
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 2,
            'region_id' => 4,
            'name' => 'Café Mirador del Lago',
            'description' => 'Café molido de 250 g inspirado en los perfiles cafeteros de la región de Atitlán. Su tueste oscuro y su intensidad fuerte ofrecen una taza con carácter, cuerpo pronunciado y notas de cacao tostado.',
            'price' => 13.00,
            'stock' => 30,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Molido',
            'roast_type' => 'Oscuro',
            'intensity' => 'Fuerte',
            'caffeine_type' => 'Normal',
            'weight' => 250
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 1,
            'region_id' => 1,
            'name' => 'Café Valle Panchoy Reserva',
            'description' => 'Café en grano de 500 g inspirado en los perfiles cafeteros de Antigua Guatemala. Su tueste medio y su intensidad media combinan dulzor natural, buena estructura y un aroma envolvente.',
            'price' => 23.50,
            'stock' => 20,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Grano',
            'roast_type' => 'Medio',
            'intensity' => 'Media',
            'caffeine_type' => 'Normal',
            'weight' => 500
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 3,
            'region_id' => 2,
            'name' => 'Café Sierra de los Cuchumatanes',
            'description' => 'Café en grano de 500 g inspirado en los cafés de altura de Huehuetenango. Su tueste oscuro e intensidad fuerte proporcionan una taza de cuerpo pronunciado, con notas especiadas y un aroma persistente.',
            'price' => 24.00,
            'stock' => 18,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Grano',
            'roast_type' => 'Oscuro',
            'intensity' => 'Fuerte',
            'caffeine_type' => 'Normal',
            'weight' => 500
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 1,
            'region_id' => 3,
            'name' => 'Café Bosque de Lluvia',
            'description' => 'Paquete de 10 cápsulas de café de 5,5 g cada una, inspirado en los perfiles cafeteros de Cobán. Su tueste claro e intensidad suave ofrecen una bebida ligera y equilibrada, con sutiles matices frutales.',
            'price' => 14.50,
            'stock' => 22,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Cápsulas',
            'roast_type' => 'Claro',
            'intensity' => 'Suave',
            'caffeine_type' => 'Normal',
            'weight' => 55
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 3,
            'region_id' => 4,
            'name' => 'Café San Pedro Sereno',
            'description' => 'Café molido descafeinado de 250 g inspirado en los perfiles cafeteros de Atitlán. Su tueste medio y su intensidad suave permiten disfrutar de una taza equilibrada y aromática a cualquier hora del día.',
            'price' => 13.20,
            'stock' => 16,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Molido',
            'roast_type' => 'Medio',
            'intensity' => 'Suave',
            'caffeine_type' => 'Descafeinado',
            'weight' => 250
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 2,
            'region_id' => 1,
            'name' => 'Café Finca Bruma Familiar',
            'description' => 'Café en grano de 1000 g inspirado en los perfiles cafeteros de Antigua Guatemala. Su tueste medio e intensidad media ofrecen un perfil redondo y dulce, ideal para disfrutar en casa o compartir en la oficina.',
            'price' => 42.00,
            'stock' => 12,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Grano',
            'roast_type' => 'Medio',
            'intensity' => 'Media',
            'caffeine_type' => 'Normal',
            'weight' => 1000
        ]);

        Product::create([
            'category_id' => 1,
            'brand_id' => 1,
            'region_id' => 2,
            'name' => 'Café Altura de Huehue',
            'description' => 'Café molido de 1000 g inspirado en los perfiles cafeteros de Huehuetenango. Su tueste oscuro e intensidad fuerte proporcionan una taza de cuerpo firme, sabor pronunciado y aroma prolongado.',
            'price' => 44.50,
            'stock' => 10,
            'image' => null,
            'is_active' => true,
            'presentation' => 'Molido',
            'roast_type' => 'Oscuro',
            'intensity' => 'Fuerte',
            'caffeine_type' => 'Normal',
            'weight' => 1000
        ]);


        Product::create([
            'category_id' => 2,
            'brand_id' => 2,
            'region_id' => null,
            'name' => 'Cafetera Espresso Bruma Crema',
            'description' => 'Cafetera espresso de diseño sobrio en tonos oscuros y acero cepillado. Pensada para preparar espresso con una crema consistente y una presentación elegante para cualquier cocina.',
            'price' => 129.00,
            'stock' => 14,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 2,
            'brand_id' => 1,
            'region_id' => null,
            'name' => 'Cafetera Italiana Quetzal Clásica',
            'description' => 'Cafetera italiana o moka de diseño tradicional y mango ergonómico. Ideal para preparar café intenso y aromático mediante el método clásico de extracción por presión de vapor.',
            'price' => 34.90,
            'stock' => 25,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 2,
            'brand_id' => 3,
            'region_id' => null,
            'name' => 'Prensa Francesa Maya Selva',
            'description' => 'Prensa francesa con jarra de vidrio resistente y estructura con detalles en tonos madera y verde bosque. Permite preparar café de cuerpo pronunciado conservando sus aceites naturales.',
            'price' => 28.50,
            'stock' => 30,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 2,
            'brand_id' => 2,
            'region_id' => null,
            'name' => 'Cafetera de Goteo Bruma Filtro',
            'description' => 'Cafetera de goteo de estética limpia y funcional, equipada con jarra térmica. Perfecta para preparar varias tazas de café filtrado y disfrutar de una extracción uniforme.',
            'price' => 79.00,
            'stock' => 15,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 2,
            'brand_id' => 1,
            'region_id' => null,
            'name' => 'Cafetera de Cápsulas Quetzal Compact',
            'description' => 'Cafetera de cápsulas de formato compacto y manejo sencillo. Diseñada para preparar café de forma rápida y cómoda, con un acabado discreto que encaja en cualquier espacio.',
            'price' => 89.00,
            'stock' => 18,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);


        Product::create([
            'category_id' => 3,
            'brand_id' => 3,
            'region_id' => null,
            'name' => 'Taza Palopó',
            'description' => 'Taza inspirada en la cerámica pintada de San Antonio Palopó. Su diseño combina colores vibrantes, motivos geométricos y figuras de aves, creando una pieza decorativa llena de personalidad.',
            'price' => 16.50,
            'stock' => 26,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 3,
            'brand_id' => 1,
            'region_id' => null,
            'name' => 'Taza Mayólica',
            'description' => 'Taza inspirada en la cerámica tradicional de Antigua Guatemala. Presenta una base de color blanco con motivos florales de distintos colores que evocan los patios y jardines de la ciudad colonial.',
            'price' => 17.00,
            'stock' => 22,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 3,
            'brand_id' => 2,
            'region_id' => null,
            'name' => 'Pocillo Chapín',
            'description' => 'Taza inspirada en los tradicionales pocillos de peltre guatemaltecos. Su diseño combina un cuerpo blanco con un borde azul, aportando un estilo sencillo y nostálgico para disfrutar del café diario.',
            'price' => 12.00,
            'stock' => 40,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 3,
            'brand_id' => 3,
            'region_id' => null,
            'name' => 'Taza Verde de Totonicapán',
            'description' => 'Taza inspirada en la cerámica de barro vidriado de Totonicapán. Su acabado verde brillante y su apariencia natural evocan los bosques y paisajes montañosos de Guatemala.',
            'price' => 15.50,
            'stock' => 20,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 3,
            'brand_id' => 2,
            'region_id' => null,
            'name' => 'Taza de Barro Negro',
            'description' => 'Taza inspirada en la alfarería de Chinautla. Su diseño presenta tonos oscuros y un acabado de apariencia rústica que resalta la sobriedad y la textura visual del barro.',
            'price' => 16.00,
            'stock' => 19,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 3,
            'brand_id' => 1,
            'region_id' => null,
            'name' => 'Taza de Barro Natural',
            'description' => 'Taza inspirada en la alfarería tradicional de Rabinal. Su diseño utiliza tonos tierra y relieves decorativos que transmiten calidez y una conexión visual con los materiales naturales.',
            'price' => 15.00,
            'stock' => 24,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);

        Product::create([
            'category_id' => 3,
            'brand_id' => 3,
            'region_id' => null,
            'name' => 'Taza Textil Maya',
            'description' => 'Taza inspirada en los patrones geométricos y colores de los huipiles tradicionales guatemaltecos. Su diseño celebra la riqueza visual de los textiles mayas y aporta un toque cultural a cada momento de café.',
            'price' => 16.80,
            'stock' => 28,
            'image' => null,
            'is_active' => true,
            'presentation' => null,
            'roast_type' => null,
            'intensity' => null,
            'caffeine_type' => null,
            'weight' => null
        ]);
    }
}