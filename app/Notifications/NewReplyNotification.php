<?php

namespace App\Notifications;

use App\Models\Reply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Support\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $reply;

    /**
     * Create a new notification instance.
     */
    public function __construct(Reply $reply)
    {
        $this->reply = $reply;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $ticket = $this->reply->support;
        return (new MailMessage)
            ->subject('New Reply on Ticket #' . $ticket->id)
            ->greeting('Hello')
            ->line('A new reply has been added to a support ticket you are involved with.')
            ->line('Ticket Title: ' . $ticket->title)
            ->line('Reply by: ' . $this->reply->user->name)
            ->action('View Ticket', url(route('support.show', $ticket)))
            ->line('Thank you.');
    }

    /**
     * Get the array representation of the notification for database storage.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'reply_id' => $this->reply->id,
            'support_id' => $this->reply->support->id,
            'message' => $this->reply->message,
        ];
    }
}
