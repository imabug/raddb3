<?php

namespace App\Filament\Raddb\Resources\TestDates\Tables;

use App\Filament\Raddb\Resources\TestDates\Actions\AddReportAction;
use App\Models\TestDate;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TestDatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->lazyLoaded(true)
            ->columns([
                TextColumn::make('id')
                    ->label('Survey ID')
                    ->searchable()
                    ->sortable()
                    ->icon(function ($state): ?BackedEnum {
                        // Display an icon if a survey report is available
                        $t = TestDate::find($state);
                        if (is_null($t)) {
                            return null;
                        } else {
                            return $t->hasMedia('survey_reports') ? Heroicon::DocumentText : null;
                        }
                    })
                    ->iconPosition(IconPosition::After)
                    ->url(function ($state) {
                        // Link to the survey report if available
                        $t = TestDate::find($state);
                        if (is_null($t)) {
                            return null;
                        } else {
                            return $t->hasMedia('survey_reports') ? $t->getFirstMediaUrl('survey_reports') : null;
                        }
                    }),
                TextColumn::make('machine.description')
                    ->searchable()
                    ->url(
                        fn (Model $record): string => route('filament.raddb.resources.machines.view', ['record' => $record->machine_id]),
                    ),
                TextColumn::make('testType.test_type'),
                TextColumn::make('test_date')
                    ->dateTime('Y-m-d')
                    ->sortable(),
                TextColumn::make('accession')
                    ->searchable(),
                TextColumn::make('notes')
                    ->wrap(),
            ])
            ->defaultSort('test_date', direction: 'asc')
            ->filters([
                TrashedFilter::make(),
                Filter::make('pending')
                    ->label('Pending')
                    ->query(fn (Builder $query): Builder => $query->activeMachines()->pending())
                    ->toggle()
                    ->default(),
                Filter::make('activeMachines')
                    ->label('Active machines')
                    ->query(fn (Builder $query): Builder => $query->activeMachines())
                    ->toggle(),
                // TODO: Toggle prevYear/currYear filters depending on the state of the other filter
                // i.e. if prevYear is toggled on, toggling currYear on should toggle prevYear off but
                // leave prevYear if it's already off.
                Filter::make('prevYear')
                    ->label('Previous year')
                    ->query(fn (Builder $query): Builder => $query->year(date('Y') - 1))
                    ->toggle(),
                Filter::make('currYear')
                    ->label('Current year')
                    ->query(fn (Builder $query): Builder => $query->year(date('Y')))
                    ->toggle(),
                SelectFilter::make('testType')
                    ->relationship('testType', 'test_type'),
                Filter::make('surveyDateRange')
                    ->label('Survey date range')
                    ->form([
                        DatePicker::make('surveyStart')
                            ->label('Survey start date'),
                        DatePicker::make('surveyEnd')
                            ->label('Survey end date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['surveyStart'],
                                fn (Builder $query, $date): Builder => $query->whereDate('test_date', '>=', $date),
                            )
                            ->when(
                                $data['surveyEnd'],
                                fn (Builder $query, $date): Builder => $query->whereDate('test_date', '<=', $date),
                            );
                    }),
            ])
            ->deferFilters(false)
            ->paginated([10, 20, 50])
            ->defaultPaginationPageOption(10)
            ->extremePaginationLinks()
            ->striped(true)
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    AddReportAction::make(),
                    DeleteAction::make()
                        ->label('Cancel'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
