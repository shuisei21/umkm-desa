<?php

namespace App\Filament\Admin\Resources\SeasonalCollectionResource\Pages;

use App\Filament\Admin\Resources\SeasonalCollectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Auth;

class ManageSeasonalCollections extends ManageRecords
{
    protected static string $resource = SeasonalCollectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Etalase Musiman')
                ->mutateFormDataUsing(function (array $data): array {
                    $data['is_global'] = true;
                    $data['created_by'] = Auth::id();

                    return $data;
                }),
        ];
    }
}
