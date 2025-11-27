<?php

namespace App\Repositories\Interfaces;

interface CommentRepositoryInterface
{
    public function getByTaskId(int $taskId, int $perPage = 10);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
