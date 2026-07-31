<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $users = User::factory(10)->create();

        $projects = Project::factory(5)->create([
            'user_id' => fn () => $users->random()->id,
        ]);

        Task::factory(20)->create([
            'project_id' => fn () => $projects->random()->id,
        ]);
    }
}
