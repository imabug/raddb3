<?php

namespace App\Filament\Raddb\Resources\TestDates\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class TestDateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('machine_id')
                    ->label('Machine')
                    ->relationship(
                        name: 'machine',
                        titleAttribute: 'description',
                        modifyQueryUsing: fn (Builder $query) => $query->active(),
                    )
                    ->searchable()
                    ->noSearchResultsMessage('No machines found')
                    ->searchPrompt('Search by machine description')
                    ->preload()
                    ->required(),
                Select::make('test_type_id')
                    ->label('Test type')
                    ->relationship(
                        name: 'testType',
                        titleAttribute: 'test_type',
                    )
                    ->default(1) // Routine Compliance. Would prefer to not hardcode this
                    ->required(),
                DateTimePicker::make('test_date')
                    ->label('Survey date')
                    ->format('Y-m-d H:i')
                    ->displayFormat('Y-m-d H:i')
                    ->seconds(false)
                    ->required(),
                TextInput::make('accession')
                    ->string()
                    ->maxLength(50)
                    ->default(null),
                Textarea::make('notes')
                    ->string()
                    ->maxLength(16 * 1024)
                    ->default(null)
                    ->columnSpanFull(),
                Repeater::make('testDateUser')
                    ->label('Testers')
                    ->relationship()
                    ->schema([
                        Select::make('user_id')
                            ->label('Physicist')
                            ->inlineLabel()
                            ->relationship(
                                name: 'user',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->where('role', '<>', Role::FmrResident->value)
                            )
                            ->required(),
                    ]),
            ]);
    }
}
