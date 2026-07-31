<?php

namespace App\Services\Project;

use App\Models\Project;

class UpdateProjectService
{
    public function handle(Project $project, array $data): Project
    {
        $project->update($data);

        return $project->refresh();
    }
}
