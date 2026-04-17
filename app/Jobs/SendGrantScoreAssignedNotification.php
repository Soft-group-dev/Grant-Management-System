<?php

namespace App\Jobs;

use App\Models\GrantForm;
use App\Notifications\GrantScoreAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendGrantScoreAssignedNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly int $grantFormId,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $grantForm = GrantForm::query()->with('user:id')->find($this->grantFormId);

        if (! $grantForm || ! $grantForm->user || $grantForm->grant_score === null) {
            return;
        }

        $grantForm->user->notify(new GrantScoreAssignedNotification(
            applicationId: (int) $grantForm->id,
            applicantName: (string) $grantForm->fio,
            grantScore: (float) $grantForm->grant_score,
        ));
    }
}
