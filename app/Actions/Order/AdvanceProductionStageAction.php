<?php

namespace App\Actions\Order;

use App\Enums\OrderStatus;
use App\Events\ProductionStageUpdated;
use App\Models\Order;
use App\Models\OrderProductionLog;
use App\Models\User;
use App\Services\ImageCompressionService;
use Illuminate\Http\UploadedFile;

class AdvanceProductionStageAction
{
    public function __construct(
        protected ImageCompressionService $compressor,
    ) {}

    public function execute(
        Order $order,
        ?User $actor = null,
        ?string $notes = null,
        UploadedFile|string|null $photo = null,
    ): ?OrderProductionLog {
        $nextStage = $order->getNextProductionStage();
        if (! $nextStage) {
            return null;
        }

        $photoPath = null;
        if ($photo instanceof UploadedFile) {
            $photoPath = $this->compressor->compressAndStore($photo, 'production', maxWidth: 1000, quality: 78);
        } elseif (is_string($photo) && $photo !== '') {
            $photoPath = $this->compressor->compressStoredPath($photo, maxWidth: 1000, quality: 78);
        }

        $log = $order->productionLogs()->create([
            'production_stage_id' => $nextStage->id,
            'stage_name' => $nextStage->name,
            'stage_order' => $nextStage->sort_order,
            'notes' => $notes,
            'photo_path' => $photoPath,
            'updated_by' => $actor?->id,
            'recorded_at' => now(),
        ]);

        $stages = $order->getApplicableProductionStages();
        $isLastStage = $stages->last()?->id === $nextStage->id;

        if ($isLastStage) {
            $order->update([
                'status' => $order->readyOrderStatusForDelivery(),
            ]);
        } elseif ($order->status !== OrderStatus::Produksi) {
            $order->update([
                'status' => OrderStatus::Produksi,
            ]);
        }

        event(new ProductionStageUpdated($order->refresh(), $log));

        return $log;
    }
}
