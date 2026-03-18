<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Bus\Queueable;
use App\Models\SalesRequest;

class RequestCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public SalesRequest $loadRequestStore)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Request Created')
            ->markdown('emails.request', [
                'message' => $this->generateMailMessage($notifiable),
                'receiver' => $notifiable,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Request',
            'message' => "new request need to your approval " .$this->loadRequestStore->getAttribute('request_num'),
            'request_id' => $this->loadRequestStore->getKey(),
            'direction' => $this->loadRequestStore->getAttribute('direction'),
            'request_type' => $this->loadRequestStore->getAttribute('request_type')
        ];
    }

    private function generateMailMessage($notifiable): string
    {
            return str_replace(
                ['{user_name}'],
                [
                    $notifiable->username,
                ],
                "Dear {user_name} Kindly note that new request Has been created"
            );
    }
}
