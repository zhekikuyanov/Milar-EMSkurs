<?php

namespace Database\Factories;

use App\Models\Nomenclature;
use Illuminate\Database\Eloquent\Factories\Factory;

class NomenclatureFactory extends Factory
{
    protected $model = Nomenclature::class;

    public function definition(): array
    {
        return [
            'code' => 'NOM-' . fake()->unique()->numberBetween(1000, 9999),
            'name' => fake()->words(3, true),
            'type' => fake()->randomElement(['product', 'material', 'semi-finished']),
            'unit' => 'pcs',
            'is_active' => true,
        ];
    }
}
