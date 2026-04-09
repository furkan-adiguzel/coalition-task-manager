<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProjectSeeder::class);

        $project = Project::query()->where('name', 'Website Redesign')->first();

        if (! $project) {
            return;
        }

        Task::query()->firstOrCreate(
            [
                'project_id' => $project->id,
                'name' => 'Create wireframes',
            ],
            [
                'priority' => 1,
            ]
        );

        Task::query()->firstOrCreate(
            [
                'project_id' => $project->id,
                'name' => 'Prepare database schema',
            ],
            [
                'priority' => 2,
            ]
        );

        Task::query()->firstOrCreate(
            [
                'project_id' => $project->id,
                'name' => 'Implement task board UI',
            ],
            [
                'priority' => 3,
            ]
        );
    }
}
