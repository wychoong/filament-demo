<?php

namespace App\Filament\Resources\HR\Tasks\Pages;

use App\Filament\Resources\HR\Tasks\TaskResource;
use Filament\Actions\DeleteAction;
use Filament\Inertia\Resources\Pages\EditRecord;

class EditTask extends EditRecord
{
    protected static string $resource = TaskResource::class;

    protected function getActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
