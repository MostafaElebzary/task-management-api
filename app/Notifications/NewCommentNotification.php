<?php

namespace App\Notifications;

use App\Models\Task;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $task;
    protected $comment;

    public function __construct(Task $task, Comment $comment)
    {
        $this->task = $task;
        $this->comment = $comment;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Comment on Your Task: ' . $this->task->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A new comment has been added to your task: **' . $this->task->title . '**')
            ->line('Comment by: ' . $this->comment->user->name)
            ->line('Comment: ' . $this->comment->content)
//            ->action('View Task', url('/tasks/' . $this->task->id)) //replace by frontend url
            ->line('Thank you for using our Task Management System!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'comment_id' => $this->comment->id,
            'comment_content' => $this->comment->content,
        ];
    }
}
