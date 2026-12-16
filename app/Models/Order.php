<?php

namespace App\Models;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'shop_id',
        'status',
        'delivery_type',
        'delivery_zone_id',
        'pickup_slot_id',
        'pickup_date',
        'pickup_code',
        'pickup_verified_at',
        'courier_name',
        'tracking_number',
        'shipping_address',
        'recipient_name',
        'recipient_phone',
        'buyer_notes',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'has_mto_items',
        'estimated_ready_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'delivery_type' => DeliveryType::class,
            'pickup_date' => 'date',
            'pickup_verified_at' => 'datetime',
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'total_amount' => 'integer',
            'has_mto_items' => 'boolean',
            'estimated_ready_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function pickupSlot(): BelongsTo
    {
        return $this->belongsTo(PickupSlot::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function productionLogs(): HasMany
    {
        return $this->hasMany(OrderProductionLog::class)->orderBy('stage_order')->orderBy('recorded_at');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getApplicableProductionStages(): Collection
    {
        $firstMtoProductId = $this->items->firstWhere('is_made_to_order', true)?->product_id;

        if ($firstMtoProductId) {
            $productStages = ProductionStage::where('shop_id', $this->shop_id)
                ->where('product_id', $firstMtoProductId)
                ->orderBy('sort_order')
                ->get();

            if ($productStages->isNotEmpty()) {
                return $productStages;
            }
        }

        return ProductionStage::where('shop_id', $this->shop_id)
            ->whereNull('product_id')
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextProductionStage(): ?ProductionStage
    {
        if (! $this->has_mto_items) {
            return null;
        }

        $stages = $this->getApplicableProductionStages();
        $completedStageIds = $this->productionLogs()->pluck('production_stage_id')->filter()->all();
        $completedCount = $this->productionLogs()->count();

        foreach ($stages as $index => $stage) {
            if (! in_array($stage->id, $completedStageIds, true) && $index >= $completedCount) {
                return $stage;
            }
        }

        return null;
    }

    public function readyOrderStatusForDelivery(): OrderStatus
    {
        return match ($this->delivery_type) {
            DeliveryType::Pickup => OrderStatus::SiapDiambil,
            DeliveryType::VillageCourier => OrderStatus::DalamPengantaran,
            DeliveryType::Expedition => OrderStatus::Dikirim,
        };
    }
}
