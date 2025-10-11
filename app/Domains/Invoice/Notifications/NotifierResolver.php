<?php

namespace App\Domains\Invoice\Notifications;

use InvalidArgumentException;

class NotifierResolver
{
    protected array $map;

    public function __construct(iterable $notifiers)
    {
        // $notifiers can be injected as [ 'sms' => instance, 'email' => instance ] via service provider binding
        $this->map = [];

        foreach ($notifiers as $key => $notifier) {
            $this->map[$key] = $notifier;
        }
    }

    public function resolve(string $channel = 'sms'): NotificationInterface
    {
        $channel = strtolower($channel);
        if (! isset($this->map[$channel])) {
            throw new InvalidArgumentException("Notifier for channel {$channel} not found.");
        }

        return $this->map[$channel];
    }
}
