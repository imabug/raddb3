<?php

namespace App\Filament\Reports\Widgets;

use App\Models\TestDateUser;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class MammoCE extends TableWidget
{
    public function table(Table $table): Table
    {
        $physicist = $this->pageFilters['physicist'];

        return $table
            ->query(fn (): Builder => TestDateUser::with(['user', 'testDate'])
                ->where('id', $physicist)
                ->query())
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
