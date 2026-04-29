<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Unit> */
class UnitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['piece', 'kilogram', 'liter', 'pack', 'box']),
            'short_name' => fake()->randomElement(['pcs', 'kg', 'l', 'pkg', 'box']),
        ];
    }
}
