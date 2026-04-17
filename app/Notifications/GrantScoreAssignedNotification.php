<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GrantScoreAssignedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly int $applicationId,
        public readonly string $applicantName,
        public readonly float $grantScore,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->applicationId,
            'applicant_name' => $this->applicantName,
            'grant_score' => $this->grantScore,
            'message' => sprintf(
                'Ariza #%d (%s) uchun grant balli %.2f etib belgilandi.',
                $this->applicationId,
                $this->applicantName,
                $this->grantScore
            ),
        ];
    }
}
