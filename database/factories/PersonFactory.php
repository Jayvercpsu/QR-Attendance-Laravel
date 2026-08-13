<?php

namespace Database\Factories;

use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonFactory extends Factory
{
    protected $model = Person::class;

    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'qr_code' => 'attendance-person:' . fake()->uuid(),
        ];
    }
}