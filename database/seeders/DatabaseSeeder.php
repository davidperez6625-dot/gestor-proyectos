<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Sistema',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'name' => 'Usuario Normal',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $tags = collect([
            ['name' => 'Urgente', 'color' => '#ef4444'],
            ['name' => 'Backend', 'color' => '#3b82f6'],
            ['name' => 'Frontend', 'color' => '#10b981'],
            ['name' => 'Diseño', 'color' => '#8b5cf6'],
        ])->map(fn ($tag) => Tag::create($tag));

        Project::factory(5)->create(['user_id' => $admin->id])->each(function ($project) use ($tags) {
            $project->tags()->attach($tags->random(2)->pluck('id'), ['assigned_note' => 'Prioridad inicial']);
        });

        Project::factory(5)->create(['user_id' => $user->id])->each(function ($project) use ($tags) {
            $project->tags()->attach($tags->random(2)->pluck('id'), ['assigned_note' => 'Asignado en sprint']);
        });
    }
}