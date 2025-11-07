<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewTaskAssigned extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected Task $task;
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📋 Task Assigned: ' . $this->task->title)
            ->line('A new task has been assigned to you.')
            ->line('Title: ' . $this->task->title)
            ->line('Description: ' . $this->task->description)
            ->action('View Task', url('/tasks/' . $this->task->id))
            ->line('Due date: ' . $this->task->due_date)
            ->line('Thank you for using our system!');
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
