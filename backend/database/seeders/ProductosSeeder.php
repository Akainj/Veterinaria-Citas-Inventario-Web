<?php

namespace Database\Seeders;

use App\Models\Productos;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProductosSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Productos::truncate();
        Schema::enableForeignKeyConstraints();

        $categorias = [
            ['Alimento', 'Royal Canin', 'kilos', 200, 500],
            ['Alimento', 'Pro Plan', 'kilos', 180, 450],
            ['Farmacia', 'Zoetis', 'unidad', 50, 300],
            ['Farmacia', 'Bayer', 'unidad', 80, 400],
            ['Limpieza', 'Virbac', 'mililitros', 30, 150],
            ['Accesorios', 'Kong', 'unidad', 100, 350],
            ['Higiene', 'Pet Head', 'mililitros', 60, 200]
        ];

        $nombresBase = [
            'Croquetas Adulto', 'Croquetas Cachorro', 'Croquetas Senior', 'Alimento Húmedo Res', 
            'Alimento Húmedo Pollo', 'Vacuna Rabia', 'Vacuna Quíntuple', 'Desparasitante Interno', 
            'Pipeta Antipulgas', 'Antibiótico General', 'Shampoo Pelo Blanco', 'Shampoo Piel Sensible', 
            'Limpiador de Oídos', 'Cepillo de Dientes', 'Collar Antiparasitario', 'Juguete Mordedor', 
            'Pelota de Goma', 'Cama Ortopédica', 'Arena para Gato', 'Snacks Dentales'
        ];

        for ($i = 0; $i < 50; $i++) {
            $cat = $categorias[array_rand($categorias)];
            $nombre = $nombresBase[array_rand($nombresBase)] . ' ' . ($i + 1);
            
            $precioCompra = rand($cat[3], $cat[4]);
            $precioVenta = $precioCompra + rand(50, 200);
            $fecha = now()->subDays(rand(10, 180))->subMinutes(rand(0, 1440));

            Productos::create([
                'nombre' => $nombre,
                'stock' => rand(5, 100),
                'precio_compra' => $precioCompra,
                'precio_venta' => $precioVenta,
                'cantidad' => rand(1, 20),
                'marca' => $cat[1],
                'visibilidad' => 'visible',
                'medida' => $cat[2],
                'created_at' => $fecha,
                'updated_at' => $fecha
            ]);
        }
    }
}