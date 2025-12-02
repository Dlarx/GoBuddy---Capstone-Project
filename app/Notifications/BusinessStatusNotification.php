<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BusinessStatusNotification extends Notification
{
    use Queueable;

    public string $businessName;
    public string $status;
    public ?string $reason;

    public function __construct(string $businessName, string $status, ?string $reason = null)
    {
        $this->businessName = $businessName;
        $this->status = $status;
        $this->reason = $reason;
    }

    /**
     * Deliver via database only (for Filament bell icon).
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Store notification content in the database.
     */
    public function toArray(object $notifiable): array
    {
        if ($this->status === 'approved') {
            return [
                'title' => 'Business Approved',
                'body' => "Your business '{$this->businessName}' has been approved and is now live on GoBuddy.",
                'type' => 'success',
            ];
        }

        return [
            'title' => 'Business Rejected',
            'body' => "Your business '{$this->businessName}' was rejected. Reason: {$this->reason}",
            'type' => 'danger',
        ];
    }
}
