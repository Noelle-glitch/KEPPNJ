<?php

namespace App\Filament\Resources\DashboardStats\Pages;

use App\Filament\Resources\DashboardStats\DashboardStatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDashboardStats extends ListRecords
{
    protected static string $resource = DashboardStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
