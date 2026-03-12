<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Testing\Fakes\Fake;
use Illuminate\Support\Str;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Productos>
 */
class ProductosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre'=>Str::random(20),
            'stock'=>Fake()->randomDigitNotNull(),
            'marca'=>Str::random(10),
            'precio_compra'=>Fake()->randomDigitNotNull(),
            'precio_venta'=>Fake()->randomDigitNotNull(),
            'cantidad'=>Fake()->randomDigitNotNull(),
            'visibilidad'=>fake()->randomElement(['visible','invisible']),
            'medida'=>fake()->randomElement(['gramos','kilos','mililitros','litros','unidad'])
        ];
    }
}
