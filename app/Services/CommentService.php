<?php

namespace App\Services;

use App\Repositories\Interfaces\CommentRepositoryInterface;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Notifications\NewCommentNotification;
use Illuminate\Support\Facades\Cache;

class CommentService
{
    protected $commentRepository;
    protected $taskRepository;

    public function __construct(
        CommentRepositoryInterface $commentRepository,
        TaskRepositoryInterface $taskRepository
    ) {
        $this->commentRepository = $commentRepository;
        $this->taskRepository = $taskRepository;
    }

    public function getTaskComments(int $taskId, int $perPage = 10)
    {
        // No caching for paginated comments
        return $this->commentRepository->getByTaskId($taskId, $perPage);
    }

    public function getCommentById(int $id)
    {
        return $this->commentRepository->findById($id);
    }

    public function createComment(array $data)
    {
        $comment = $this->commentRepository->create($data);

        // Get task to notify owner
        $task = $this->taskRepository->findById($data['task_id']);

        // Send notification to task owner if commenter is different
        if ($task->user_id !== $data['user_id']) {
            $task->user->notify(new NewCommentNotification($task, $comment));
        }

        // Clear single task cache (since task details include comment count)
        Cache::forget("task_{$data['task_id']}");

        return $comment;
    }

    public function updateComment(int $id, array $data)
    {
        $comment = $this->commentRepository->update($id, $data);

        return $comment;
    }

    public function deleteComment(int $id)
    {
        $comment = $this->commentRepository->findById($id);
        $taskId = $comment->task_id;

        $result = $this->commentRepository->delete($id);

        // Clear task cache (comment count changed)
        Cache::forget("task_{$taskId}");

        return $result;
    }
}
