<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Services\TaskService;
use App\Http\Resources\TaskResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'assigned_to', 'per_page']);
        $tasks = $this->taskService->getAllTasks($filters);

        return msgdata(true, 'Tasks retrieved successfully',
            TaskResource::collection($tasks)->response()->getData(true),
            Response::HTTP_OK
        );
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', \App\Models\Task::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $task = $this->taskService->createTask($data);

        return msgdata(true, 'Task created successfully',
            new TaskResource($task),
            Response::HTTP_CREATED
        );
    }

    public function show(int $id): JsonResponse
    {
        try {
            $task = $this->taskService->getTaskById($id);

            $this->authorize('view', $task);

            return msgdata(true, 'Task retrieved successfully',
                new TaskResource($task),
                Response::HTTP_OK
            );
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return msg(false, 'Unauthorized access to this task', Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        try {
            $task = $this->taskService->getTaskById($id);

            $this->authorize('update', $task);

            $updatedTask = $this->taskService->updateTask($id, $request->validated());

            return msgdata(true, 'Task updated successfully',
                new TaskResource($updatedTask),
                Response::HTTP_OK
            );
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return msg(false, 'You are not authorized to update this task', Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $task = $this->taskService->getTaskById($id);

            $this->authorize('delete', $task);

            $this->taskService->deleteTask($id);

            return msg(true, 'Task deleted successfully', Response::HTTP_OK);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return msg(false, 'You are not authorized to delete this task', Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function myTasks(Request $request): JsonResponse
    {
        $tasks = $this->taskService->getUserTasks($request->user()->id);

        return msgdata(true, 'Your tasks retrieved successfully',
            TaskResource::collection($tasks)->response()->getData(true),
            Response::HTTP_OK
        );
    }

    public function assignedToMe(Request $request): JsonResponse
    {
        $tasks = $this->taskService->getAssignedTasks($request->user()->id);

        return msgdata(true, 'Tasks assigned to you retrieved successfully',
            TaskResource::collection($tasks)->response()->getData(true),
            Response::HTTP_OK
        );
    }
}
