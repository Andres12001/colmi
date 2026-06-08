<?php

namespace App\Jobs;

use App\Models\Subscription;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ExpireSubscriptions implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $expiredCount = Subscription::where('status', 'active')
                ->where('ends_at', '<', now())
                ->update(['status' => 'expired']);

            if ($expiredCount > 0) {
                Log::info("Expired {$expiredCount} subscriptions");
            }
        } catch (\Exception $e) {
            Log::error('Error expiring subscriptions', ['error' => $e->getMessage()]);
        }
    }
}
