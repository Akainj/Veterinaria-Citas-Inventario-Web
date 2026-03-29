<?php

namespace Database\Seeders;

use App\Models\Productos;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Croquetas Adulto',
                'stock' => 50,
                'precio_compra' => 250.00,
                'precio_venta' => 350.00,
                'cantidad' => 20,
                'marca' => 'Royal Canin',
                'visibilidad' => 'visible',
                'medida' => 'kilos',
            ],
            [
                'nombre' => 'Vacuna Triple Viral',
                'stock' => 30,
                'precio_compra' => 150.00,
                'precio_venta' => 250.00,
                'cantidad' => 1,
                'marca' => 'Zoetis',
                'visibilidad' => 'visible',
                'medida' => 'unidad',
            ],
            [
                'nombre' => 'Shampoo Antipulgas',
                'stock' => 40,
                'precio_compra' => 80.00,
                'precio_venta' => 120.00,
                'cantidad' => 250,
                'marca' => 'Virbac',
                'visibilidad' => 'visible',
                'medida' => 'mililitros',
            ],
            [
                'nombre' => 'Antipulgas Gota',
                'stock' => 25,
                'precio_compra' => 200.00,
                'precio_venta' => 300.00,
                'cantidad' => 1,
                'marca' => 'Frontline',
                'visibilidad' => 'visible',
                'medida' => 'unidad',
            ],
            [
                'nombre' => 'Croquetas Cachorro',
                'stock' => 35,
                'precio_compra' => 280.00,
                'precio_venta' => 380.00,
                'cantidad' => 15,
                'marca' => 'Hill\'s',
                'visibilidad' => 'visible',
                'medida' => 'kilos',
            ],
        ];

        foreach ($productos as $producto) {
            Productos::firstOrCreate(
                ['nombre' => $producto['nombre']],
                $producto
            );
        }
    }
}
