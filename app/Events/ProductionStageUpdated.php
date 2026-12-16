<?php

namespace App\Events;

use App\Models\Order;
use App\Models\OrderProductionLog;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductionStageUpdated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Order $order,
        public OrderProductionLog $log,
    ) {}
}
