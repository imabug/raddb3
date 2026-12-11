<?php

namespace App\Filament\Raddb\Resources\Machines\Pages;

use App\Filament\Raddb\Resources\Machines\MachineResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;

class CreateMachine extends CreateRecord
{
    protected static string $resource = MachineResource::class;

    protected function preserveFormDataWhenCreatingAnother(array $data): array
    {
        return Arr::only(
            $data,
            [
                'facility_id',
                'location_id',
                'modality_id',
            ],
        );
    }

    protected function afterCreate(): void
    {
        // Tube modalities.  Should be a more flexible way to do this
        $tubeModalities = [1, 2, 3, 4, 5, 7, 8, 13, 14, 15, 16, 17, 18, 23, 24];
        if (in_array($this->record->modality_id, $tubeModalities, true)) {
            // TODO: Add a new tube after a machine has been created based on the
            // machine's modality.
            // Notification::make()
            //     ->title('Add a tube for '.$this->record->description.' would be the next step')
            //     ->info()
            //     ->send();
        }
    }
}
