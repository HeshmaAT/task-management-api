<?php

namespace App\Http\Controllers\Api\V1\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectIndexRequest;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\Project\ProjectResource;
use App\Models\Project;
use App\Services\Project\CreateProjectService;
use App\Services\Project\DeleteProjectService;
use App\Services\Project\ProjectQueryService;
use App\Services\Project\UpdateProjectService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ProjectController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly ProjectQueryService $projectQueryService,
        private readonly CreateProjectService $createProjectService,
        private readonly UpdateProjectService $updateProjectService,
        private readonly DeleteProjectService $deleteProjectService
    ) {
    }

    public function index(ProjectIndexRequest $request): JsonResponse
    {
        Gate::authorize('viewAny', Project::class);

        $projects = $this->projectQueryService->paginateForUser(
            user: $request->user(),
            status: $request->get('status'),
            perPage: $request->integer('per_page', 15)
        );

        return $this->resourceResponse(
            resource: ProjectResource::collection($projects),
            message: 'Projects retrieved successfully.'
        );
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        Gate::authorize('create', Project::class);

        $project = $this->createProjectService->handle(
            user: $request->user(),
            data: $request->validated()
        );

        $project->loadCount('tasks');

        return $this->resourceResponse(
            resource: new ProjectResource($project),
            message: 'Project created successfully.',
            statusCode: HttpResponse::HTTP_CREATED
        );
    }

    public function show(Project $project): JsonResponse
    {
        Gate::authorize('view', $project);

        $project->loadCount('tasks');

        return $this->resourceResponse(
            resource: new ProjectResource($project),
            message: 'Project retrieved successfully.'
        );
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        Gate::authorize('update', $project);

        $project = $this->updateProjectService->handle(
            project: $project,
            data: $request->validated()
        );

        $project->loadCount('tasks');

        return $this->resourceResponse(
            resource: new ProjectResource($project),
            message: 'Project updated successfully.'
        );
    }

    public function destroy(Project $project): Response
    {
        Gate::authorize('delete', $project);

        $this->deleteProjectService->handle($project);

        return $this->noContentResponse();
    }
}
