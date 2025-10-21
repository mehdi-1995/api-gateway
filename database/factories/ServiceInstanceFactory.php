<?php

namespace Database\Factories;

use App\Models\ServiceInstance;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceInstanceFactory extends Factory
{
    protected $model = ServiceInstance::class;

    public function definition()
    {
        return [
            'service_id' => \App\Models\Service::factory(),
            'url' => $this->faker->url,
            'is_active' => true,
            'weight' => 1,
            'current_connections' => 0,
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

    public function weighted($weight)
    {
        return $this->state(function (array $attributes) use ($weight) {
            return [
                'weight' => $weight,
            ];
        });
    }
}
