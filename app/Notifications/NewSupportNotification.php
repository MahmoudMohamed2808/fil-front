<?php

namespace App\Notifications;

use App\Models\Support;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Support\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSupportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $support;

    /**
     * Create a new notification instance.
     */
    public function __construct(Support $support)
    {
        $this->support = $support;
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
        return (new MailMessage)
            ->subject('New Support Ticket – ' . $this->support->title)
            ->greeting('Hello')
            ->line('A new support ticket has been created.')
            ->line('Title: ' . $this->support->title)
            ->action('View Ticket', url(route('admin.supports.index')))
            ->line('Thank you for using our platform.');
    }

    /**
     * Get the array representation of the notification for database storage.
 */
    public function toArray(object $notifiable): array
    {
        return [
            'support_id' => $this->support->id,
            'title' => $this->support->title,
            'message' => $this->support->message,
        ];
    }
}
