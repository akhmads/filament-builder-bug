<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Page;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['is_home']) AND $data['is_home'] == '1')
        {
            Page::query()->update([
                'is_home' => '0'
            ]);
        }

        return $data;
    }
}
