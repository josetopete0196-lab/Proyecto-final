<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        // Alumno de prueba + 2 alumnos aleatorios
        $students = collect([
            User::factory()->create([
                'name' => 'Alumno Demo',
                'email' => 'alumno@example.com',
            ]),
        ])->merge(User::factory(2)->create());

        foreach ($students as $user) {
            $tags = collect(['Examen', 'Proyecto', 'Urgente', 'Lectura'])
                ->map(fn ($name) => Tag::factory()->for($user)->create(['name' => $name]));

            $subjects = collect(['Matemáticas', 'Programación', 'Bases de Datos', 'Inglés'])
                ->map(fn ($name) => Subject::factory()->for($user)->create(['name' => $name]));

            foreach ($subjects as $subject) {
                Task::factory(5)
                    ->for($user)
                    ->for($subject)
                    ->create()
                    ->each(function (Task $task) use ($tags) {
                        $task->tags()->attach($tags->random(rand(1, 2))->pluck('id'));
                    });
            }
        }
    }
}
