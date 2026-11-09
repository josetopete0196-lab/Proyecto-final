<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Matemáticas', 'Programación', 'Física', 'Inglés', 'Bases de Datos', 'Historia']),
            'teacher' => fake()->name(),
            'color' => fake()->hexColor(),
        ];
    }
}
