<?php

namespace App\Filament\Seller\Resources\ProductionStageResource\Pages;

use App\Filament\Seller\Resources\ProductionStageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Auth;

class ManageProductionStages extends ManageRecords
{
    protected static string $resource = ProductionStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Tahap Produksi')
                ->mutateFormDataUsing(function (array $data): array {
                    $data['shop_id'] = Auth::user()?->shop?->id;

                    return $data;
                }),
        ];
    }
}
