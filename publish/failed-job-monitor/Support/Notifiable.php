<?php

namespace App\Support\FailedJobMonitor;

use Illuminate\Notifications\Notifiable as NotifiableTrait;
use Spatie\FailedJobMonitor\Notifiable as VendorNotifiable;

class Notifiable extends VendorNotifiable
{
    use NotifiableTrait;

    public function routeNotificationForDiscord(): ?string
    {
        $url = config('failed-job-monitor.discord.webhook_url');

        return is_string($url) && $url !== '' ? $url : null;
    }
}
