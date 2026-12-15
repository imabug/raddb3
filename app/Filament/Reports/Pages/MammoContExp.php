<?php

namespace App\Filament\Reports\Pages;

use App\Models\User;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MammoContExp extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Mammo Continued Experience';

    protected string $view = 'filament.reports.pages.mammo-cont-exp';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static function table(Table $table): Table
    {
        /**
         * The Mammo continued experience report should list the two most recent
         * mammography surveys for every machine tested by the selected physicist/resident
         *
         * Step 1: Select the physicist/resident to generate the report for.
         * Step 2: Find all the mammography/breast biopsy surveys associated with
         *         the selected physicist/resident.
         * Step 3: Get the two most recent annual surveys for each machine surveyed.
         */
        return $table
            ->lazyLoaded()
            ->query(fn (): Builder => User::query()
                ->with([
                    'testDate' => function ($query) {
                        $query->where('test_date', '>=', now()->year - 1) // Test dates from this year and the previous year
                            ->orWhere('test_type_id', 1) // Routine survey
                            ->orWhere('test_type_id', 2); // Acceptance test
                    },
                ])) // Base query to get users and their test dates from the past two years
            ->columns([
                TextColumn::make('name')
                    ->label('Physicist'),
            ]);
    }
}
