<?php

namespace App\Filament\Resources\DashboardStats\Pages;

use App\Filament\Resources\DashboardStats\DashboardStatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDashboardStat extends EditRecord
{
    protected static string $resource = DashboardStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
