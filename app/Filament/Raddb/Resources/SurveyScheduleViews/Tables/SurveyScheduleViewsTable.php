<?php

namespace App\Filament\Raddb\Resources\SurveyScheduleViews\Tables;

use App\Filament\Raddb\Resources\TestDates\Actions\AddReportAction;
use App\Models\TestDate;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SurveyScheduleViewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->lazyLoaded(true)
            ->columns([
                TextColumn::make('id')
                    ->label('Machine ID')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Machine')
                    ->searchable()
                    ->wrap()
                    ->url(
                        fn (Model $record): string => route('filament.raddb.resources.machines.view', ['record' => $record->id]),
                    ),
                TextColumn::make('prevSurveyId')
                    ->label('Prev Survey ID')
                    ->icon(function ($state): ?BackedEnum {
                        // Display an icon if a survey report is available
                        return TestDate::find($state)->hasMedia('survey_reports') ? Heroicon::DocumentText : null;
                    })
                    ->iconPosition(IconPosition::After)
                    ->url(function ($state) {
                        // Link to the survey report if available
                        $t = TestDate::find($state);

                        return $t->hasMedia('survey_reports') ? $t->getFirstMediaUrl('survey_reports') : null;
                    }),
                TextColumn::make('prevSurveyDate')
                    ->label('Prev Survey Date')
                    ->date('Y-m-d')
                    ->sortable(),
                TextColumn::make('currSurveyId')
                    ->label('Current Survey ID')
                    ->icon(function ($state): ?BackedEnum {
                        // Display an icon if a survey report is available
                        return TestDate::find($state)->hasMedia('survey_reports') ? Heroicon::DocumentText : null;
                    })
                    ->iconPosition(IconPosition::After)
                    ->url(function ($state) {
                        // Link to the survey report if available
                        $t = TestDate::find($state);

                        return $t->hasMedia('survey_reports') ? $t->getFirstMediaUrl('survey_reports') : null;
                    }),
                TextColumn::make('currSurveyDate')
                    ->label('Current Survey Date')
                    ->date('Y-m-d')
                    ->sortable(),
            ])
            ->defaultSort('prevSurveyDate', direction: 'asc')
            ->paginated([50, 100, 150])
            ->defaultPaginationPageOption(50)
            ->extremePaginationLinks()
            ->striped(true)
            ->filters([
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
                                fn (Builder $query, $date): Builder => $query->whereDate('currSurveyDate', '>=', $date),
                            )
                            ->when(
                                $data['surveyEnd'],
                                fn (Builder $query, $date): Builder => $query->whereDate('currSurveyDate', '<=', $date),
                            );
                    }),
            ])
            ->deferFilters(false)
            ->headerActions([
                Action::make('createSurvey')
                    ->label('Add survey')
                    ->url(fn (): string => route('filament.raddb.resources.test-dates.create')),
                AddReportAction::make(),

            ]);
    }
}
