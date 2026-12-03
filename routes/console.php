<?php

use App\Models\Site;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sites:check-subscriptions', function () {
    $now = now();
    $expired = Site::where('subscription_status', 'active')
        ->whereNotNull('expires_at')
        ->where('expires_at', '<', $now)
        ->update([
            'subscription_status' => 'expired',
            'suspension_reason' => 'انتهت صلاحية باقة الاشتراك. يرجى التجديد لتفعيل الموقع فوراً.',
        ]);

    $this->info("Subscription check completed. {$expired} sites marked as expired.");
})->purpose('Check and expire past-due site subscriptions');

Schedule::command('sites:check-subscriptions')->daily();

