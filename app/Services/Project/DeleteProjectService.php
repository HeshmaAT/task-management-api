<?php

namespace App\Services\Project;

use App\Models\Project;
use Illuminate\Support\Facades\DB;

class DeleteProjectService
{
    public function handle(Project $project): void
    {
        DB::transaction(function () use ($project) {
            $project->tasks()->delete();
            $project->delete();
        });
    }
}
