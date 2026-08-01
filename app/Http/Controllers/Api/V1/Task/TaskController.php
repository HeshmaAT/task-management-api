<?php

namespace App\Http\Controllers\Api\V1\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\TaskIndexRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\Task\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Services\Task\CreateTaskService;
use App\Services\Task\DeleteTaskService;
use App\Services\Task\TaskQueryService;
use App\Services\Task\UpdateTaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class TaskController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly TaskQueryService $taskQueryService,
        private readonly CreateTaskService $createTaskService,
        private readonly UpdateTaskService $updateTaskService,
        private readonly DeleteTaskService $deleteTaskService
    ) {
    }

    public function index(TaskIndexRequest $request, Project $project): JsonResponse
    {
        Gate::authorize('viewAny', [Task::class, $project]);

        $tasks = $this->taskQueryService->paginateForProject(
            project: $project,
            filters: $request->validated()
        );

        return $this->resourceResponse(
            resource: TaskResource::collection($tasks),
            message: 'Tasks retrieved successfully.'
        );
    }

    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        Gate::authorize('create', [Task::class, $project]);

        $task = $this->createTaskService->handle(
            project: $project,
            data: $request->validated()
        );

        return $this->resourceResponse(
            resource: new TaskResource($task),
            message: 'Task created successfully.',
            statusCode: HttpResponse::HTTP_CREATED
        );
    }

    public function show(Project $project, Task $task): JsonResponse
    {
        Gate::authorize('view', $task);

        return $this->resourceResponse(
            resource: new TaskResource($task),
            message: 'Task retrieved successfully.'
        );
    }

    public function update(UpdateTaskRequest $request, Project $project, Task $task): JsonResponse
    {
        Gate::authorize('update', $task);

        $task = $this->updateTaskService->handle(
            task: $task,
            data: $request->validated()
        );

        return $this->resourceResponse(
            resource: new TaskResource($task),
            message: 'Task updated successfully.'
        );
    }

    public function destroy(Project $project, Task $task): Response
    {
        Gate::authorize('delete', $task);

        $this->deleteTaskService->handle($task);

        return $this->noContentResponse();
    }
}
