<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Services\CommentService;
use App\Http\Resources\CommentResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index(Request $request, int $taskId): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $comments = $this->commentService->getTaskComments($taskId, $perPage);

            return msgdata(true, 'Comments retrieved successfully',
                CommentResource::collection($comments)->response()->getData(true),
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }


    public function store(StoreCommentRequest $request): JsonResponse
    {
        $this->authorize('create', \App\Models\Comment::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        try {
            $comment = $this->commentService->createComment($data);

            return msgdata(true, 'Comment created successfully',
                new CommentResource($comment),
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function update(UpdateCommentRequest $request, int $id): JsonResponse
    {
        try {
            $comment = $this->commentService->getCommentById($id);

            $this->authorize('update', $comment);

            $updatedComment = $this->commentService->updateComment($id, $request->validated());

            return msgdata(true, 'Comment updated successfully',
                new CommentResource($updatedComment),
                Response::HTTP_OK
            );
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return msg(false, 'You are not authorized to update this comment', Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $comment = $this->commentService->getCommentById($id);

            $this->authorize('delete', $comment);

            $this->commentService->deleteComment($id);

            return msg(true, 'Comment deleted successfully', Response::HTTP_OK);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return msg(false, 'You are not authorized to delete this comment', Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }
}
