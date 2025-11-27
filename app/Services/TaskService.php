<?php

namespace App\Services;

use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class TaskService
{
    protected $taskRepository;

    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function getAllTasks(array $filters = [])
    {
        return $this->taskRepository->all($filters);
    }

    public function getTaskById(int $id)
    {
        // Cache single task details
        return Cache::remember("task_{$id}", 3600, function () use ($id) {
            return $this->taskRepository->findById($id);
        });
    }

    public function createTask(array $data)
    {
        $task = $this->taskRepository->create($data);

        return $task;
    }

    public function updateTask(int $id, array $data)
    {
        $task = $this->taskRepository->update($id, $data);

        Cache::forget("task_{$id}");

        return $task;
    }

    public function deleteTask(int $id)
    {
        $result = $this->taskRepository->delete($id);

        Cache::forget("task_{$id}");

        return $result;
    }

    public function getUserTasks(int $userId)
    {
        return $this->taskRepository->getTasksByUser($userId);
    }

    public function getAssignedTasks(int $userId)
    {
        return $this->taskRepository->getAssignedTasks($userId);
    }
}
