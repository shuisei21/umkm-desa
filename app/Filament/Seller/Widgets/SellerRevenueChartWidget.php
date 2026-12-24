<?php

namespace App\Filament\Seller\Widgets;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class SellerRevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 4,
    ];

    protected ?string $heading = 'Omzet 30 Hari Terakhir';

    protected ?string $maxHeight = '270px';

    public static function canView(): bool
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        if ($shopId === 0) {
            return false;
        }

        return Payment::where('status', PaymentStatus::Lunas->value)
            ->whereHas('order', fn ($q) => $q->where('shop_id', $shopId))
            ->where(function ($q) {
                $since = now()->subDays(29)->startOfDay();
                $q->where('paid_at', '>=', $since)
                    ->orWhere(function ($sub) use ($since) {
                        $sub->whereNull('paid_at')->where('created_at', '>=', $since);
                    });
            })
            ->exists();
    }

    protected function getData(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;
        $start = now()->subDays(29)->startOfDay();
        $end = now()->endOfDay();

        $payments = Payment::where('status', PaymentStatus::Lunas->value)
            ->whereHas('order', fn ($q) => $q->where('shop_id', $shopId))
            ->where(function ($q) use ($start) {
                $q->where('paid_at', '>=', $start)
                    ->orWhere(function ($sub) use ($start) {
                        $sub->whereNull('paid_at')->where('created_at', '>=', $start);
                    });
            })
            ->get(['amount', 'paid_at', 'created_at']);

        $byDate = [];
        foreach ($payments as $payment) {
            $dateKey = ($payment->paid_at ?? $payment->created_at)->format('Y-m-d');
            $byDate[$dateKey] = ($byDate[$dateKey] ?? 0) + (int) $payment->amount;
        }

        $labels = [];
        $values = [];
        foreach (CarbonPeriod::create($start, $end) as $date) {
            $key = $date->format('Y-m-d');
            $labels[] = $date->locale('id')->translatedFormat('d M');
            $values[] = $byDate[$key] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Omzet Lunas (Rp)',
                    'data' => $values,
                    'borderColor' => '#D9A441',
                    'backgroundColor' => 'rgba(217, 164, 65, 0.16)',
                    'pointBackgroundColor' => '#132219',
                    'pointBorderColor' => '#D9A441',
                    'pointRadius' => 3,
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
