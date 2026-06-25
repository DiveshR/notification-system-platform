<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendNotificationBatchJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $notificationId,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $notification = Notification::find($this->notificationId);

        if (! $notification) {
            return;
        }

        User::query()
            ->select('id')
            ->chunk(1000, function ($users) use ($notification) {
                foreach ($users as $user) {

                    // 1. Create delivery record FIRST (important design rule)
                    $delivery = $notification->deliveries()->create([
                        'user_id' => $user->id,
                        'status' => 1, // pending
                        'attempt_count' => 0,
                    ]);

                    // 2. Send notification (mock for now)
                    try {
                        // later: FCM / Web Push
                        $this->sendToUser($user);

                        $delivery->update([
                            'status' => 'sent',
                            'sent_at' => now(),
                        ]);
                    } catch (\Exception $e) {

                        $delivery->update([
                            'status' => 'failed',
                            'last_error' => $e->getMessage(),
                            'attempt_count' => 1,
                        ]);
                    }
                }
            });
    }

    private function sendToUser($user): void
    {
        // simulate push notification
        logger("Sending notification to user {$user->id}");
    }
}
