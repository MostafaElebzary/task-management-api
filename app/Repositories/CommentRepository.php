<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\Interfaces\CommentRepositoryInterface;

class CommentRepository implements CommentRepositoryInterface
{
    protected $model;

    public function __construct(Comment $model)
    {
        $this->model = $model;
    }

    public function getByTaskId(int $taskId, int $perPage = 10)
    {
        return $this->model->where('task_id', $taskId)
            ->with('user:id,name,email')
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id)
    {
        return $this->model->with('user')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $comment = $this->model->findOrFail($id);
        $comment->update($data);
        return $comment->fresh();
    }

    public function delete(int $id)
    {
        $comment = $this->model->findOrFail($id);
        return $comment->delete();
    }
}
