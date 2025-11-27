<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class TaskRepository implements TaskRepositoryInterface
{
    protected $model;

    public function __construct(Task $model)
    {
        $this->model = $model;
    }

    public function all(array $filters = [])
    {
        $query = $this->model->with(['user', 'assignedUser']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        // Add pagination
        $perPage = $filters['per_page'] ?? 15;
        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id)
    {
        return $this->model->with(['user', 'assignedUser', 'comments.user'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $task = $this->model->findOrFail($id);
        $task->update($data);
        return $task->fresh();
    }

    public function delete(int $id)
    {
        $task = $this->model->findOrFail($id);
        return $task->delete();
    }

    public function getTasksByUser(int $userId)
    {
        return $this->model->where('user_id', $userId)
            ->with(['assignedUser', 'comments'])
            ->latest()
            ->paginate(15);
    }

    public function getAssignedTasks(int $userId)
    {
        return $this->model->where('assigned_to', $userId)
            ->with(['user', 'comments'])
            ->latest()
            ->paginate(15);
    }
}
