<?php

namespace Database\Factories;

use App\Models\Nomenclature;
use App\Models\TechnologyRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

class TechnologyRouteFactory extends Factory
{
    protected $model = TechnologyRoute::class;

    public function definition(): array
    {
        return [
            'code' => 'ROUTE-' . fake()->unique()->numberBetween(100, 999),
            'name' => fake()->words(3, true),
            'nomenclature_id' => Nomenclature::factory(),
            'version' => '1.0',
            'is_active' => true,
        ];
    }
}
