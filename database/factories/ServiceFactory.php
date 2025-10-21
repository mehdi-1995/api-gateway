<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word . ' Service',
            'base_url' => $this->faker->url,
            'prefix' => $this->faker->unique()->word,
            'is_active' => true,
            'load_balancing_strategy' => 'round_robin',
        ];
    }

    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }
}
