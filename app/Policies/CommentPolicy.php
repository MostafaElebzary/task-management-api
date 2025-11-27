<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Determine if the user can view any comments.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view comments
    }

    /**
     * Determine if the user can create comments.
     */
    public function create(User $user): bool
    {
        return true; // All authenticated users can create comments
    }

    /**
     * Determine if the user can update the comment.
     */
    public function update(User $user, Comment $comment): bool
    {
        // Only the comment author can update
        return $comment->user_id === $user->id;
    }

    /**
     * Determine if the user can delete the comment.
     */
    public function delete(User $user, Comment $comment): bool
    {
        // Only the comment author can delete
        return $comment->user_id === $user->id;
    }
}
