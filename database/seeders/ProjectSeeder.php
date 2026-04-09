<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
                     'Website Redesign',
                     'Mobile App',
                     'Admin Panel',
                 ] as $name) {
            Project::query()->firstOrCreate([
                'name' => $name,
            ]);
        }
    }
}
