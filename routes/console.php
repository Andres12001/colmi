<?php

use App\Jobs\ExpireSubscriptions;
use App\Models\CvAnalysis;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Expire subscriptions that have passed their end date
Schedule::job(new ExpireSubscriptions)->hourly()->name('expire-subscriptions');

// Auto-delete analyses older than 24h for users without active subscription
Schedule::call(function () {
    $analyses = CvAnalysis::where('created_at', '<', now()->subHours(24))
        ->get();

    foreach ($analyses as $analysis) {
        $user = $analysis->user;
        if ($user && $user->activeSubscription) {
            continue; // Skip users with active subscriptions
        }

        if ($analysis->file_path) {
            Storage::disk('local')->delete($analysis->file_path);
        }
        $analysis->delete();
    }
})->hourly()->name('cleanup-expired-analyses');
