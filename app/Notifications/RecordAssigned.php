<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class RecordAssigned extends Notification implements ShouldQueue
{
    use Queueable;

    public $entityType;
    public $entityId;
    public $title;
    public $url;
    public $assignerName;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $entityType, int $entityId, string $title, string $url, string $assignerName)
    {
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->title = $title;
        $this->url = $url;
        $this->assignerName = $assignerName;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $typeLabel = ucfirst($this->entityType);
        
        return (new MailMessage)
            ->subject("New {$typeLabel} Assigned: {$this->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$this->assignerName} has assigned a new {$this->entityType} to you.")
            ->line("Title: {$this->title}")
            ->action('View Details', url($this->url))
            ->line('Thank you for using CRMify!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'entity_type'   => $this->entityType,
            'entity_id'     => $this->entityId,
            'title'         => $this->title,
            'url'           => $this->url,
            'assigner_name' => $this->assignerName,
            'message'       => "{$this->assignerName} assigned a {$this->entityType} to you: {$this->title}",
        ];
    }
    
    /**
     * Get the broadcastable representation of the notification.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
