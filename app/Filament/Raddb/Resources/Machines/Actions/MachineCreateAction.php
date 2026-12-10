<?php

namespace App\Filament\Raddb\Resources\Machines\Actions;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;

class MachineCreateAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function configure(): Action
    {
        return CreateAction::make()
            ->after();
    }
}
