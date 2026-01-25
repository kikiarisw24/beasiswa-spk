<?php

namespace App\Filament\Admin\Resources\CriteriaResource\Pages;

use App\Filament\Admin\Resources\CriteriaResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateCriteria extends CreateRecord
{
    protected static string $resource = CriteriaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Kriteria berhasil dibuat')
            ->body('Kriteria baru telah ditambahkan.');
    }
}
