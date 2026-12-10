<?php

namespace Database\Seeders;

use App\Models\Chocolate;
use Illuminate\Database\Seeder;

class ChocolateSeeder extends Seeder
{
    /**
     * Seed the application's database with the 3 base chocolates.
     * Safe to run multiple times: uses updateOrCreate by unique name.
     */
    public function run(): void
    {
        $items = [
            [
                'nombre' => 'Chocolate negro',
                'descripcion' => 'Chocolate intenso con alto contenido de cacao.',
                'tipo' => 'negro',
                'precio' => 12000.00,
                'porcentaje_cacao' => 70,
                'cantidad_disponible' => 50,
                'imagen' => null, // [FaltaImagen] - agregar ruta real después
                'disponible' => true,
            ],
            [
                'nombre' => 'Chocolate blanco',
                'descripcion' => 'Chocolate cremoso y dulce a base de manteca de cacao.',
                'tipo' => 'blanco',
                'precio' => 10000.00,
                'porcentaje_cacao' => null,
                'cantidad_disponible' => 40,
                'imagen' => null, // [FaltaImagen] - agregar ruta real después
                'disponible' => true,
            ],
            [
                'nombre' => 'Chocolate con leche',
                'descripcion' => 'Chocolate suave con leche, equilibrio entre cacao y dulzura.',
                'tipo' => 'con_leche',
                'precio' => 11000.00,
                'porcentaje_cacao' => 35,
                'cantidad_disponible' => 60,
                'imagen' => null, // [FaltaImagen] - agregar ruta real después
                'disponible' => true,
            ],
        ];

        foreach ($items as $item) {
            Chocolate::updateOrCreate(
                ['nombre' => $item['nombre']],
                $item
            );
        }
    }
}
