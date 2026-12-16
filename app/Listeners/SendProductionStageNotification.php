<?php

namespace App\Listeners;

use App\Events\ProductionStageUpdated;
use App\Notifications\ProductionStageChangedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendProductionStageNotification implements ShouldQueue
{
    public function handle(ProductionStageUpdated $event): void
    {
        $buyer = $event->order->buyer;
        if (! $buyer) {
            return;
        }

        $buyer->notify(new ProductionStageChangedNotification($event->order, $event->log));
    }
}
