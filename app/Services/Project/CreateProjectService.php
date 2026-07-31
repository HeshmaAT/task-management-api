<?php

namespace App\Services\Project;

use App\Models\Project;
use App\Models\User;

class CreateProjectService
{
    public function handle(User $user, array $data): Project
    {
        return $user->projects()->create($data);
    }
}
